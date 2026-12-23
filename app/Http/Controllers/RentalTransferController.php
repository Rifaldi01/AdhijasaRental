<?php

namespace App\Http\Controllers;

use App\Models\RentalAccessory;
use App\Models\RentalAccessoryStock;
use App\Models\RentalDivision;
use App\Models\RentalCategory;
use App\Models\IntegrationPartner;
use App\Models\IntegrationOutbox;
use App\Models\RentalItem;
use App\Models\RentalStockMovement;
use App\Models\RentalTransfer;
use App\Models\RentalTransferDetail;
use App\Support\OperationsNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalTransferController extends Controller
{
    public function index(): View
    {
        $transfers = RentalTransfer::with(['sourceDivision', 'destinationDivision'])
            ->latest()->paginate(20);
        return view('transfers.index', compact('transfers'));
    }

    public function create(): View
    {
        return view('transfers.form', [
            'divisions' => RentalDivision::where('is_active', true)->orderBy('name')->get(),
            'items' => RentalItem::where('status', 'available')->orderBy('name')->get(),
            'accessories' => RentalAccessory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'source_division_id' => ['required', 'exists:rental_divisions,id'],
            'destination_system' => ['required', 'in:AdhijasaRental,PenjualanApp'],
            'destination_division_id' => ['nullable', 'required_if:destination_system,AdhijasaRental', 'exists:rental_divisions,id', 'different:source_division_id'],
            'destination_division_code' => ['nullable', 'required_if:destination_system,PenjualanApp', 'string', 'max:40'],
            'items' => ['nullable', 'array'],
            'items.*' => ['required', 'distinct', 'exists:rental_items,id'],
            'accessories' => ['nullable', 'array'],
            'accessories.*.id' => ['required', 'exists:rental_accessories,id'],
            'accessories.*.quantity' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        abort_if(empty($data['items']) && collect($data['accessories'] ?? [])->sum('quantity') < 1, 422, 'Pilih minimal satu item atau accessories.');

        DB::transaction(function () use ($data) {
            $transfer = RentalTransfer::create([
                'uuid' => (string) Str::uuid(),
                'transfer_number' => 'TRF-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'source_division_id' => $data['source_division_id'],
                'source_division_code' => RentalDivision::find($data['source_division_id'])->code,
                'destination_division_code' => RentalDivision::find($data['destination_division_id'])->code,
                'source_system' => 'AdhijasaRental',
                'destination_system' => 'AdhijasaRental',
                'destination_division_id' => $data['destination_system'] === 'AdhijasaRental' ? $data['destination_division_id'] : null,
                'source_division_code' => RentalDivision::findOrFail($data['source_division_id'])->code,
                'destination_division_code' => $data['destination_system'] === 'AdhijasaRental' ? RentalDivision::findOrFail($data['destination_division_id'])->code : $data['destination_division_code'],
                'source_system' => 'AdhijasaRental',
                'destination_system' => $data['destination_system'],
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
                'requested_by' => auth()->id(),
            ]);

            foreach ($data['items'] ?? [] as $itemId) {
                $item = RentalItem::findOrFail($itemId);
                $transfer->details()->create([
                    'item_type' => 'item', 'item_id' => $item->id,
                    'item_code' => $item->asset_code, 'item_name' => $item->name,
                    'serial_number' => $item->serial_number,
                    'category_name' => $item->category?->name, 'condition' => $item->condition,
                    'requested_quantity' => 1,
                ]);
            }

            foreach ($data['accessories'] ?? [] as $row) {
                $quantity = (int) $row['quantity'];
                if ($quantity < 1) continue;
                $accessory = RentalAccessory::findOrFail($row['id']);
                $transfer->details()->create([
                    'item_type' => 'accessory', 'item_id' => $accessory->id,
                    'item_code' => $accessory->code, 'item_name' => $accessory->name,
                    'unit' => $accessory->unit, 'requested_quantity' => $quantity,
                ]);
            }
        });

        OperationsNotifier::roles(['superAdmin','manager','admin'], 'Permintaan transfer baru', 'Ada permintaan perpindahan stok antar divisi.', route('transfers.index'));
        return redirect()->route('transfers.index')->with('status', 'Permintaan transfer berhasil dibuat.');
    }

    public function show(RentalTransfer $transfer): View
    {
        $transfer->load(['sourceDivision', 'destinationDivision', 'details']);
        return view('transfers.show', compact('transfer'));
    }

    public function approve(RentalTransfer $transfer): RedirectResponse
    {
        abort_unless(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']), 403);
        abort_unless($transfer->status === 'pending', 409);
        $transfer->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]);
        OperationsNotifier::roles(['gudang'], 'Transfer disetujui', 'Transfer disetujui dan siap diproses oleh gudang.', route('transfers.index'));
        return back()->with('status', 'Transfer disetujui. Menunggu pengiriman dari gudang asal.');
    }

    public function ship(RentalTransfer $transfer): RedirectResponse
    {
        abort_unless(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin', 'gudang']), 403);
        abort_unless($transfer->source_division_id !== null, 409, 'Transfer ini dikirim oleh sistem eksternal.');

        DB::transaction(function () use ($transfer) {
            $lockedTransfer = RentalTransfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();
            if ($lockedTransfer->status !== 'approved' || $lockedTransfer->source_division_id === null) {
                throw ValidationException::withMessages(['transfer' => 'Transfer belum disetujui atau sudah diproses.']);
            }

            foreach ($lockedTransfer->details as $detail) {
                if ($detail->item_type === 'item') {
                    $item = RentalItem::whereKey($detail->item_id)->lockForUpdate()->firstOrFail();
                    if ($item->status !== 'available' || (int) $item->division_id !== (int) $lockedTransfer->source_division_id) {
                        throw ValidationException::withMessages(['items' => "Item {$item->serial_number} tidak tersedia di divisi asal."]);
                    }
                    $item->update(['status' => 'in_transfer']);
                    $detail->update(['approved_quantity' => 1, 'shipped_quantity' => 1]);
                    continue;
                }

                $stock = RentalAccessoryStock::where('accessory_id', $detail->item_id)
                    ->where('division_id', $lockedTransfer->source_division_id)
                    ->lockForUpdate()->first();
                $qty = $detail->requested_quantity;
                if (! $stock || $stock->available_quantity < $qty) {
                    throw ValidationException::withMessages(['accessories' => "Stok {$detail->item_name} di divisi asal tidak mencukupi."]);
                }
                $before = $stock->quantity;
                $stock->decrement('quantity', $qty);
                if ($lockedTransfer->destination_division_id === null) {
                    RentalAccessory::whereKey($detail->item_id)->lockForUpdate()->firstOrFail()->decrement('stock', $qty);
                }
                $detail->update(['approved_quantity' => $qty, 'shipped_quantity' => $qty]);
                RentalStockMovement::create([
                    'accessory_id' => $detail->item_id, 'division_id' => $lockedTransfer->source_division_id,
                    'movement_type' => 'transfer_out', 'quantity' => $qty,
                    'stock_before' => $before, 'stock_after' => $before - $qty,
                    'reference_type' => RentalTransfer::class, 'reference_id' => $lockedTransfer->id,
                    'created_by' => auth()->id(), 'notes' => 'Transfer keluar '.$lockedTransfer->transfer_number,
                ]);
            }

            $lockedTransfer->update(['status' => 'shipped', 'shipped_by' => auth()->id(), 'shipped_at' => now()]);
        });

        $sentTransfer = RentalTransfer::with('details')->findOrFail($transfer->id);
        if ($sentTransfer->destination_division_id === null) {
            $partner = IntegrationPartner::firstOrCreate(
                ['code' => 'PENJUALAN_APP'],
                ['uuid' => (string) Str::uuid(), 'name' => 'PenjualanApp', 'base_url' => config('services.adhijasa_integration.partner_url'), 'status' => 'active']
            );
            if (! $partner->base_url) $partner->update(['base_url' => config('services.adhijasa_integration.partner_url')]);
            IntegrationOutbox::create([
                'event_uuid' => (string) Str::uuid(),
                'partner_id' => $partner->id,
                'event_type' => 'transfer.requested',
                'aggregate_type' => RentalTransfer::class,
                'aggregate_id' => (string) $sentTransfer->id,
                'payload' => [
                    'external_request_id' => $sentTransfer->uuid,
                    'source_system' => 'AdhijasaRental',
                    'destination_system' => 'PenjualanApp',
                    'source_division_code' => $sentTransfer->source_division_code,
                    'destination_division_code' => $sentTransfer->destination_division_code,
                    'items' => $sentTransfer->details->where('item_type', 'item')->map(fn ($d) => [
                        'serial_number' => $d->serial_number,
                        'asset_code' => $d->item_code,
                        'name' => $d->item_name,
                        'category_name' => $d->category_name,
                        'condition' => $d->condition,
                    ])->values()->all(),
                    'accessories' => $sentTransfer->details->where('item_type', 'accessory')->map(fn ($d) => [
                        'code' => $d->item_code, 'name' => $d->item_name,
                        'unit' => $d->unit, 'quantity' => $d->shipped_quantity,
                    ])->values()->all(),
                    'notes' => $sentTransfer->notes,
                ],
                'status' => 'pending',
                'available_at' => now(),
            ]);
        }
        OperationsNotifier::roles(['superAdmin','manager','admin'], 'Transfer dikirim', 'Barang transfer sedang dalam perjalanan ke divisi tujuan.', route('transfers.index'));
        return back()->with('status', 'Transfer berhasil dikirim. Stok sedang dalam perjalanan.');
    }

    public function receive(RentalTransfer $transfer): RedirectResponse
    {
        abort_unless(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin', 'gudang']), 403);

        DB::transaction(function () use ($transfer) {
            $lockedTransfer = RentalTransfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();
            if ($lockedTransfer->status !== 'shipped') {
                throw ValidationException::withMessages(['transfer' => 'Transfer belum dikirim.']);
            }

            foreach ($lockedTransfer->details as $detail) {
                if ($lockedTransfer->source_division_id === null) {
                    if ($detail->item_type === 'item') {
                        $categoryName = $detail->category_name ?: 'Transfer Integrasi';
                        $category = RentalCategory::firstOrCreate(
                            ['slug' => Str::slug($categoryName)],
                            ['name' => $categoryName, 'is_active' => true]
                        );
                        $item = RentalItem::withTrashed()->where('serial_number', $detail->serial_number)->lockForUpdate()->first();
                        $values = [
                            'category_id' => $category->id,
                            'division_id' => $lockedTransfer->destination_division_id,
                            'asset_code' => $detail->item_code ?: $detail->serial_number,
                            'name' => $detail->item_name,
                            'serial_number' => $detail->serial_number,
                            'condition' => $detail->condition ?: 'good',
                            'status' => 'available',
                        ];
                        if ($item) { if ($item->trashed()) $item->restore(); $item->update($values); } else $item = RentalItem::create($values);
                        $detail->update(['item_id' => $item->id, 'received_quantity' => 1]);
                        continue;
                    }

                    $accessory = RentalAccessory::withTrashed()->where('code', $detail->item_code)->lockForUpdate()->first();
                    if (! $accessory) {
                        $accessory = RentalAccessory::create([
                            'code' => $detail->item_code,
                            'name' => $detail->item_name,
                            'unit' => $detail->unit ?: 'pcs',
                            'stock' => 0,
                            'minimum_stock' => 0,
                            'is_active' => true,
                        ]);
                    } elseif ($accessory->trashed()) {
                        $accessory->restore();
                    }
                    $qty = $detail->requested_quantity;
                    $stock = RentalAccessoryStock::firstOrCreate(
                        ['accessory_id' => $accessory->id, 'division_id' => $lockedTransfer->destination_division_id],
                        ['quantity' => 0, 'reserved_quantity' => 0]
                    );
                    $stock = RentalAccessoryStock::whereKey($stock->id)->lockForUpdate()->firstOrFail();
                    $before = $stock->quantity;
                    $stock->increment('quantity', $qty);
                    $accessory->increment('stock', $qty);
                    $detail->update(['item_id' => $accessory->id, 'received_quantity' => $qty]);
                    RentalStockMovement::create([
                        'accessory_id' => $accessory->id, 'division_id' => $lockedTransfer->destination_division_id,
                        'movement_type' => 'transfer_in', 'quantity' => $qty,
                        'stock_before' => $before, 'stock_after' => $before + $qty,
                        'reference_type' => RentalTransfer::class, 'reference_id' => $lockedTransfer->id,
                        'created_by' => auth()->id(), 'notes' => 'Transfer masuk '.$lockedTransfer->transfer_number,
                    ]);
                    continue;
                }

                if ($detail->item_type === 'item') {
                    $item = RentalItem::whereKey($detail->item_id)->lockForUpdate()->firstOrFail();
                    if ($item->status !== 'in_transfer') {
                        throw ValidationException::withMessages(['items' => "Status item {$item->serial_number} tidak valid untuk diterima."]);
                    }
                    $item->update(['division_id' => $lockedTransfer->destination_division_id, 'status' => 'available']);
                    $detail->update(['received_quantity' => 1]);
                    continue;
                }

                $qty = $detail->shipped_quantity;
                $accessory = RentalAccessory::whereKey($detail->item_id)->lockForUpdate()->firstOrFail();
                $stock = RentalAccessoryStock::firstOrCreate(
                    ['accessory_id' => $detail->item_id, 'division_id' => $lockedTransfer->destination_division_id],
                    ['quantity' => 0, 'reserved_quantity' => 0]
                );
                $stock = RentalAccessoryStock::whereKey($stock->id)->lockForUpdate()->firstOrFail();
                $before = $stock->quantity;
                $stock->increment('quantity', $qty);
                $detail->update(['received_quantity' => $qty]);
                RentalStockMovement::create([
                    'accessory_id' => $detail->item_id, 'division_id' => $lockedTransfer->destination_division_id,
                    'movement_type' => 'transfer_in', 'quantity' => $qty,
                    'stock_before' => $before, 'stock_after' => $before + $qty,
                    'reference_type' => RentalTransfer::class, 'reference_id' => $lockedTransfer->id,
                    'created_by' => auth()->id(), 'notes' => 'Transfer masuk '.$lockedTransfer->transfer_number,
                ]);
            }

            $lockedTransfer->update(['status' => 'received', 'received_by' => auth()->id(), 'received_at' => now()]);

            if ($lockedTransfer->source_division_id === null) {
                $partner = IntegrationPartner::where('code', 'PENJUALAN_APP')->first();
                if ($partner) {
                    IntegrationOutbox::create([
                        'event_uuid' => (string) Str::uuid(),
                        'partner_id' => $partner->id,
                        'event_type' => 'transfer.status',
                        'aggregate_type' => RentalTransfer::class,
                        'aggregate_id' => (string) $lockedTransfer->id,
                        'payload' => ['external_request_id' => $lockedTransfer->external_request_id, 'status' => 'received'],
                        'status' => 'pending',
                        'available_at' => now(),
                    ]);
                }
            }
        });

        OperationsNotifier::roles(['superAdmin','manager','admin'], 'Transfer diterima', 'Penerimaan transfer telah dikonfirmasi.', route('transfers.index'));
        return back()->with('status', 'Transfer diterima. Lokasi item dan stok divisi tujuan telah diperbarui.');
    }

    public function reject(RentalTransfer $transfer): RedirectResponse
    {
        abort_unless(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']), 403);
        abort_unless($transfer->status === 'pending', 409);
        $transfer->update(['status' => 'rejected', 'approved_by' => auth()->id(), 'approved_at' => now()]);
        return back()->with('status', 'Permintaan transfer ditolak.');
    }
}
