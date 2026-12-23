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
    public function catalog(): JsonResponse
    {
        $divisions=RentalDivision::where('is_active',true)->get(['id','code','name']);
        $items=RentalItem::with('division')->whereIn('status',['available','rented','maintenance'])->get()
            ->map(fn($item)=>[
                'code'=>$item->asset_code,'name'=>$item->name,'serial_number'=>$item->serial_number,
                'division_code'=>$item->division?->code,'category_name'=>$item->category?->name,
                'condition'=>$item->condition,'status'=>$item->status,
            ]);
        $accessories=RentalAccessory::with('stocks.division')->where('is_active',true)->get()
            ->map(fn($a)=>[
                'code'=>$a->code,'name'=>$a->name,'unit'=>$a->unit,'total_stock'=>$a->stock,
                'stocks'=>$a->stocks->map(fn($s)=>[
                    'division_code'=>$s->division?->code,'quantity'=>$s->quantity,
                    'available_quantity'=>$s->available_quantity,
                ])->values(),
            ]);

        return response()->json([
            'system'=>'AdhijasaRental','generated_at'=>now()->toISOString(),
            'divisions'=>$divisions,'items'=>$items,'accessories'=>$accessories,
        ]);
    }

    public function storeTransfer(Request $request): JsonResponse
    {
        $data=$request->validate([
            'external_request_id'=>['required','string','max:120'],
            'source_system'=>['required','in:AdhijasaRental,PenjualanApp'],
            'destination_system'=>['required','in:AdhijasaRental,PenjualanApp','different:source_system'],
            'source_division_code'=>['required','string','max:40'],
            'destination_division_code'=>['required','string','max:40'],
            'items'=>['nullable','array'],
            'items.*.serial_number'=>['required','string','max:120','distinct'],
            'items.*.asset_code'=>['nullable','string','max:60'],
            'items.*.name'=>['nullable','string','max:160'],
            'items.*.category_name'=>['nullable','string','max:120'],
            'items.*.condition'=>['nullable','string','max:30'],
            'accessories'=>['nullable','array'],
            'accessories.*.code'=>['required','string','max:60','distinct'],
            'accessories.*.name'=>['nullable','string','max:160'],
            'accessories.*.unit'=>['nullable','string','max:30'],
            'accessories.*.quantity'=>['required','integer','min:1'],
            'notes'=>['nullable','string','max:2000'],
        ]);

        if(empty($data['items']) && empty($data['accessories'])) {
            throw ValidationException::withMessages(['items'=>'Minimal satu item atau accessories harus dikirim.']);
        }
        if($data['source_system']!=='PenjualanApp' || $data['destination_system']!=='AdhijasaRental') {
            throw ValidationException::withMessages(['destination_system'=>'Endpoint ini hanya menerima transfer yang ditujukan ke AdhijasaRental.']);
        }

        $partner=IntegrationPartner::firstOrCreate(
            ['code'=>'PENJUALAN_APP'],
            ['uuid'=>(string)Str::uuid(),'name'=>'PenjualanApp','base_url'=>config('services.adhijasa_integration.partner_url'),'status'=>'active']
        );
        if (! $partner->base_url) $partner->update(['base_url'=>config('services.adhijasa_integration.partner_url')]);
        $idempotencyKey=(string)($request->header('Idempotency-Key') ?: $data['external_request_id']);
        $existing=IntegrationRequest::where('idempotency_key',$idempotencyKey)->first();
        if($existing){
            return response()->json(['message'=>'Permintaan sudah pernah diterima.','request_uuid'=>$existing->uuid,'status'=>$existing->status],200);
        }

        $destination=RentalDivision::where('code',$data['destination_division_code'])->firstOrFail();

        $transfer=DB::transaction(function() use($data,$partner,$idempotencyKey,$destination){
            $requestRecord=IntegrationRequest::create([
                'uuid'=>(string)Str::uuid(),
                'request_number'=>'EXT-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'partner_id'=>$partner->id,'direction'=>'inbound',
                'requesting_system'=>'PenjualanApp','fulfilling_system'=>'AdhijasaRental',
                'status'=>'pending','idempotency_key'=>$idempotencyKey,'notes'=>$data['notes']??null,
            ]);

            $transfer=RentalTransfer::create([
                'uuid'=>(string)Str::uuid(),
                'transfer_number'=>'EXT-TRF-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'source_division_id'=>null,'destination_division_id'=>$destination->id,
                'source_division_code'=>$data['source_division_code'],
                'external_request_id'=>$data['external_request_id'],
                'destination_division_code'=>$data['destination_division_code'],
                'source_system'=>'PenjualanApp','destination_system'=>'AdhijasaRental',
                'status'=>'shipped','shipped_at'=>now(),'notes'=>'Transfer masuk dari PenjualanApp '.$data['external_request_id'].'. '.($data['notes']??''),
                'requested_by'=>null,
            ]);

            foreach($data['items']??[] as $row){
                $transfer->details()->create([
                    'item_type'=>'item','item_id'=>0,'item_code'=>$row['asset_code']??$row['serial_number'],
                    'item_name'=>$row['name']??'Item transfer','serial_number'=>$row['serial_number'],
                    'category_name'=>$row['category_name']??'Transfer Integrasi',
                    'condition'=>$row['condition']??'good','requested_quantity'=>1,
                ]);
                $requestRecord->details()->create([
                    'item_type'=>'item','local_identifier'=>null,'external_identifier'=>$row['serial_number'],
                    'serial_number'=>$row['serial_number'],'item_name'=>$row['name']??'Item transfer','requested_quantity'=>1,
                ]);
            }

            foreach($data['accessories']??[] as $row){
                $transfer->details()->create([
                    'item_type'=>'accessory','item_id'=>0,'item_code'=>$row['code'],
                    'item_name'=>$row['name']??$row['code'],'unit'=>$row['unit']??'pcs',
                    'requested_quantity'=>(int)$row['quantity'],
                ]);
                $requestRecord->details()->create([
                    'item_type'=>'accessory','external_identifier'=>$row['code'],
                    'item_name'=>$row['name']??$row['code'],'requested_quantity'=>(int)$row['quantity'],
                ]);
            }

            return $transfer;
        });

        IntegrationLog::create([
            'partner_id'=>$partner->id,'event'=>'transfer.request.received','status'=>'success',
            'idempotency_key'=>$idempotencyKey,'request_payload'=>$request->all(),
            'response_payload'=>['transfer_uuid'=>$transfer->uuid],
        ]);

        return response()->json(['message'=>'Transfer masuk berhasil diterima.','transfer_uuid'=>$transfer->uuid,'transfer_number'=>$transfer->transfer_number,'status'=>$transfer->status],201);
    }

    public function transferStatus(string $uuid): JsonResponse
    {
        $transfer=RentalTransfer::with(['details'])->where('uuid',$uuid)->firstOrFail();
        return response()->json([
            'uuid'=>$transfer->uuid,'transfer_number'=>$transfer->transfer_number,'status'=>$transfer->status,
            'source_system'=>$transfer->source_system,'destination_system'=>$transfer->destination_system,
            'source_division_code'=>$transfer->source_division_code,'destination_division_code'=>$transfer->destination_division_code,
            'approved_at'=>$transfer->approved_at,'shipped_at'=>$transfer->shipped_at,'received_at'=>$transfer->received_at,
            'details'=>$transfer->details->map(fn($d)=>[
                'type'=>$d->item_type,'code'=>$d->item_code,'name'=>$d->item_name,
                'serial_number'=>$d->serial_number,'quantity'=>$d->requested_quantity,
            ]),
        ]);
    }

    public function updateRemoteStatus(Request $request,string $uuid): JsonResponse
    {
        $data=$request->validate(['status'=>['required','in:shipped,received,rejected']]);
        $transfer=RentalTransfer::where('uuid',$uuid)->firstOrFail();
        if ($transfer->status === $data['status']) {
            return response()->json(['uuid'=>$transfer->uuid,'status'=>$transfer->status]);
        }

        if($transfer->source_division_id===null && $data['status']==='shipped' && $transfer->status==='approved'){
            $transfer->update(['status'=>'shipped','shipped_at'=>now()]);
        }elseif($transfer->destination_division_id===null && $data['status']==='received' && $transfer->status==='shipped'){
            DB::transaction(function () use ($transfer) {
                $locked = RentalTransfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();
                foreach ($locked->details()->where('item_type', 'item')->get() as $detail) {
                    RentalItem::whereKey($detail->item_id)->where('status', 'in_transfer')->update(['status' => 'transferred']);
                }
                $locked->update(['status'=>'received','received_at'=>now()]);
            });
        }elseif($data['status']==='rejected' && $transfer->status==='pending'){
            $transfer->update(['status'=>'rejected']);
        }else{
            throw ValidationException::withMessages(['status'=>'Transisi status transfer tidak valid.']);
        }

        IntegrationLog::create([
            'event'=>'transfer.remote.status','status'=>'success',
            'request_payload'=>$request->all(),
            'response_payload'=>['transfer_uuid'=>$transfer->uuid,'status'=>$transfer->status],
        ]);

        return response()->json(['uuid'=>$transfer->uuid,'status'=>$transfer->status]);
    }
}
