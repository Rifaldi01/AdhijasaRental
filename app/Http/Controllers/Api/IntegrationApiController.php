<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IntegrationLog;
use App\Models\IntegrationPartner;
use App\Models\IntegrationRequest;
use App\Models\RentalAccessory;
use App\Models\RentalDivision;
use App\Models\RentalItem;
use App\Models\RentalTransfer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class IntegrationApiController extends Controller
{
    public function catalog(Request $request): JsonResponse
    {
        $divisions = RentalDivision::where('is_active', true)->get(['id', 'code', 'name']);
        $items = RentalItem::with('division')
            ->whereIn('status', ['available', 'rented', 'maintenance'])
            ->get(['id', 'asset_code', 'name', 'serial_number', 'division_id', 'condition', 'status', 'updated_at'])
            ->map(fn ($item) => [
                'id' => $item->id, 'code' => $item->asset_code, 'name' => $item->name,
                'serial_number' => $item->serial_number, 'division_code' => $item->division?->code,
                'condition' => $item->condition, 'status' => $item->status, 'updated_at' => $item->updated_at,
            ]);
        $accessories = RentalAccessory::with('stocks.division')
            ->where('is_active', true)
            ->get()
            ->map(fn ($accessory) => [
                'id' => $accessory->id, 'code' => $accessory->code, 'name' => $accessory->name,
                'unit' => $accessory->unit, 'total_stock' => $accessory->stock,
                'stocks' => $accessory->stocks->map(fn ($stock) => [
                    'division_code' => $stock->division?->code,
                    'quantity' => $stock->quantity,
                    'available_quantity' => $stock->available_quantity,
                ])->values(),
                'updated_at' => $accessory->updated_at,
            ]);

        return response()->json([
            'system' => config('app.name', 'AdhijasaRental'),
            'generated_at' => now()->toISOString(),
            'divisions' => $divisions,
            'items' => $items,
            'accessories' => $accessories,
        ]);
    }

    public function storeTransfer(Request $request): JsonResponse
    {
        $data = $request->validate([
            'external_request_id' => ['required', 'string', 'max:120'],
            'source_division_code' => ['required', 'string', 'exists:rental_divisions,code'],
            'destination_division_code' => ['required', 'string', 'exists:rental_divisions,code', 'different:source_division_code'],
            'items' => ['nullable', 'array'],
            'items.*.serial_number' => ['required', 'string', 'max:120'],
            'accessories' => ['nullable', 'array'],
            'accessories.*.code' => ['required', 'string', 'exists:rental_accessories,code'],
            'accessories.*.quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if (empty($data['items']) && empty($data['accessories'])) {
            throw ValidationException::withMessages(['items' => 'Minimal satu item atau accessories harus dikirim.']);
        }

        $partner = IntegrationPartner::firstOrCreate(
            ['code' => 'PENJUALAN_APP'],
            ['uuid' => (string) Str::uuid(), 'name' => 'PenjualanApp', 'status' => 'active']
        );

        $idempotencyKey = (string) ($request->header('Idempotency-Key') ?: $data['external_request_id']);
        $existing = IntegrationRequest::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return response()->json([
                'message' => 'Permintaan sudah pernah diterima.',
                'request_uuid' => $existing->uuid,
                'request_number' => $existing->request_number,
                'status' => $existing->status,
            ], 200);
        }

        $source = RentalDivision::where('code', $data['source_division_code'])->firstOrFail();
        $destination = RentalDivision::where('code', $data['destination_division_code'])->firstOrFail();

        $transfer = DB::transaction(function () use ($data, $partner, $idempotencyKey, $source, $destination) {
            $requestRecord = IntegrationRequest::create([
                'uuid' => (string) Str::uuid(),
                'request_number' => 'EXT-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'partner_id' => $partner->id,
                'direction' => 'inbound',
                'requesting_system' => 'PenjualanApp',
                'fulfilling_system' => 'AdhijasaRental',
                'status' => 'pending',
                'idempotency_key' => $idempotencyKey,
                'notes' => $data['notes'] ?? null,
            ]);

            $transfer = RentalTransfer::create([
                'uuid' => (string) Str::uuid(),
                'transfer_number' => 'EXT-TRF-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'source_division_id' => $source->id,
                'destination_division_id' => $destination->id,
                'status' => 'pending',
                'notes' => 'Permintaan dari PenjualanApp: '.$data['external_request_id'].'. '.($data['notes'] ?? ''),
                'requested_by' => null,
            ]);

            foreach ($data['items'] ?? [] as $row) {
                $item = RentalItem::where('serial_number', $row['serial_number'])->firstOrFail();
                $transfer->details()->create([
                    'item_type' => 'item', 'item_id' => $item->id,
                    'item_code' => $item->asset_code, 'item_name' => $item->name,
                    'serial_number' => $item->serial_number, 'requested_quantity' => 1,
                ]);
                $requestRecord->details()->create([
                    'item_type' => 'item', 'local_identifier' => (string) $item->id,
                    'external_identifier' => $row['serial_number'], 'serial_number' => $item->serial_number,
                    'item_name' => $item->name, 'requested_quantity' => 1,
                ]);
            }

            foreach ($data['accessories'] ?? [] as $row) {
                $accessory = RentalAccessory::where('code', $row['code'])->firstOrFail();
                $qty = (int) $row['quantity'];
                $transfer->details()->create([
                    'item_type' => 'accessory', 'item_id' => $accessory->id,
                    'item_code' => $accessory->code, 'item_name' => $accessory->name,
                    'requested_quantity' => $qty,
                ]);
                $requestRecord->details()->create([
                    'item_type' => 'accessory', 'local_identifier' => (string) $accessory->id,
                    'external_identifier' => $row['code'], 'item_name' => $accessory->name,
                    'requested_quantity' => $qty,
                ]);
            }

            return $transfer;
        });

        IntegrationLog::create([
            'partner_id' => $partner->id, 'event' => 'transfer.request.received',
            'status' => 'success', 'idempotency_key' => $idempotencyKey,
            'request_payload' => $request->all(),
            'response_payload' => ['transfer_uuid' => $transfer->uuid],
        ]);

        return response()->json([
            'message' => 'Permintaan transfer berhasil diterima.',
            'transfer_uuid' => $transfer->uuid,
            'transfer_number' => $transfer->transfer_number,
            'status' => $transfer->status,
        ], 201);
    }

    public function transferStatus(string $uuid): JsonResponse
    {
        $transfer = RentalTransfer::with(['sourceDivision', 'destinationDivision', 'details'])
            ->where('uuid', $uuid)->firstOrFail();

        return response()->json([
            'uuid' => $transfer->uuid,
            'transfer_number' => $transfer->transfer_number,
            'status' => $transfer->status,
            'source' => $transfer->sourceDivision?->code,
            'destination' => $transfer->destinationDivision?->code,
            'approved_at' => $transfer->approved_at,
            'shipped_at' => $transfer->shipped_at,
            'received_at' => $transfer->received_at,
            'details' => $transfer->details->map(fn ($detail) => [
                'type' => $detail->item_type,
                'code' => $detail->item_code,
                'serial_number' => $detail->serial_number,
                'requested_quantity' => $detail->requested_quantity,
                'shipped_quantity' => $detail->shipped_quantity,
                'received_quantity' => $detail->received_quantity,
            ]),
        ]);
    }
}
