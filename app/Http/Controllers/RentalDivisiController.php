<?php

namespace App\Http\Controllers;

use App\Models\RentalAccessory;
use App\Models\RentalAccessoryStock;
use App\Models\RentalDivision;
use App\Models\RentalDivisi;
use App\Models\RentalItem;
use App\Models\RentalStockMovement;
use App\Support\OperationsNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalDivisiController extends Controller
{
    public function index(): View
    {
        $loans=RentalDivisi::with(['sourceDivision','divisi','requester','details.accessory'])->latest()->paginate(20);
        return view('rental-divisi.index',compact('loans'));
    }

    public function create(): View
    {
        return view('rental-divisi.form',[
            'divisions'=>RentalDivision::where('is_active',true)->orderBy('name')->get(),
            'items'=>RentalItem::with('division')->where('status','available')->orderBy('name')->get(),
            'accessories'=>RentalAccessory::with('stocks.division')->where('is_active',true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data=$request->validate([
            'source_division_id'=>['required','exists:rental_divisions,id'],
            'divisi_id'=>['required','different:source_division_id','exists:rental_divisions,id'],
            'item_ids'=>['nullable','array'],
            'item_ids.*'=>['required','distinct','exists:rental_items,id'],
            'accessories'=>['nullable','array'],
            'accessories.*'=>['nullable','integer','min:0'],
            'description'=>['nullable','string','max:2000'],
        ]);
        $hasAccessories=collect($data['accessories']??[])->sum()>0;
        if(empty($data['item_ids']) && !$hasAccessories) throw ValidationException::withMessages(['item_ids'=>'Pilih minimal satu item atau accessories.']);

        DB::transaction(function() use($data){
            foreach($data['item_ids']??[] as $itemId){
                $item=RentalItem::whereKey($itemId)->lockForUpdate()->firstOrFail();
                if((int)$item->division_id!==(int)$data['source_division_id'] || $item->status!=='available'){
                    throw ValidationException::withMessages(['item_ids'=>'Item '.$item->serial_number.' tidak tersedia pada divisi asal.']);
                }
            }
            foreach($data['accessories']??[] as $accessoryId=>$qty){
                $qty=(int)$qty;
                if($qty<1) continue;
                $stock=RentalAccessoryStock::where('accessory_id',$accessoryId)->where('division_id',$data['source_division_id'])->lockForUpdate()->first();
                if(!$stock || $stock->available_quantity<$qty){
                    $accessory=RentalAccessory::find($accessoryId);
                    throw ValidationException::withMessages(['accessories'=>'Stok '.($accessory?->name??'accessories').' pada divisi asal tidak mencukupi.']);
                }
            }
            $loan=RentalDivisi::create([
                'source_division_id'=>$data['source_division_id'],
                'divisi_id'=>$data['divisi_id'],
                'item_id'=>$data['item_ids']??[],
                'kode_pinjaman'=>'DIV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'description'=>$data['description']??null,
                'status'=>'pending',
                'requested_by'=>auth()->id(),
            ]);
            foreach($data['accessories']??[] as $accessoryId=>$qty){
                if((int)$qty>0) $loan->details()->create(['accessories_id'=>$accessoryId,'qty'=>(int)$qty,'status'=>'pending']);
            }
        });

        OperationsNotifier::roles(['superAdmin','manager','admin'], 'Permintaan pinjaman divisi', 'Ada permintaan peminjaman aset antar divisi baru.', route('rental-divisi.index'));
        return redirect()->route('rental-divisi.index')->with('status','Permintaan pinjaman divisi berhasil dibuat.');
    }

    public function show(RentalDivisi $rentalDivisi): View
    {
        $rentalDivisi->load(['sourceDivision','divisi','details.accessory','requester']);
        $items=RentalItem::withTrashed()->whereIn('id',$rentalDivisi->item_id??[])->get();
        return view('rental-divisi.show',['loan'=>$rentalDivisi,'items'=>$items]);
    }

    public function approve(RentalDivisi $rentalDivisi): RedirectResponse
    {
        abort_unless($rentalDivisi->status==='pending',409);
        $rentalDivisi->update(['status'=>'approved','approved_by'=>auth()->id(),'approved_at'=>now()]);
        OperationsNotifier::user($rentalDivisi->requester, 'Pinjaman divisi disetujui', 'Permintaan '.$rentalDivisi->kode_pinjaman.' telah disetujui.', route('rental-divisi.show',$rentalDivisi));
        return back()->with('status','Permintaan pinjaman divisi disetujui.');
    }

    public function dispatch(RentalDivisi $rentalDivisi): RedirectResponse
    {
        abort_unless($rentalDivisi->status==='approved',409);
        DB::transaction(function() use($rentalDivisi){
            $loan=RentalDivisi::whereKey($rentalDivisi->id)->lockForUpdate()->firstOrFail();
            foreach($loan->item_id??[] as $itemId){
                $item=RentalItem::whereKey($itemId)->lockForUpdate()->firstOrFail();
                if((int)$item->division_id!==(int)$loan->source_division_id || $item->status!=='available'){
                    throw ValidationException::withMessages(['items'=>'Item '.$item->serial_number.' sudah tidak tersedia.']);
                }
                $item->update(['division_id'=>$loan->divisi_id]);
            }
            foreach($loan->details as $detail){
                $source=RentalAccessoryStock::where('accessory_id',$detail->accessories_id)->where('division_id',$loan->source_division_id)->lockForUpdate()->firstOrFail();
                if($source->available_quantity<$detail->qty) throw ValidationException::withMessages(['stock'=>'Stok accessories tidak mencukupi saat pengiriman.']);
                $destination=RentalAccessoryStock::firstOrCreate(
                    ['accessory_id'=>$detail->accessories_id,'division_id'=>$loan->divisi_id],
                    ['quantity'=>0,'reserved_quantity'=>0]
                );
                $destination=RentalAccessoryStock::whereKey($destination->id)->lockForUpdate()->firstOrFail();
                $sourceBefore=$source->quantity;
                $destinationBefore=$destination->quantity;
                $source->decrement('quantity',$detail->qty);
                $destination->increment('quantity',$detail->qty);
                $detail->update(['status'=>'dispatched']);
                RentalStockMovement::create([
                    'accessory_id'=>$detail->accessories_id,'division_id'=>$loan->source_division_id,
                    'movement_type'=>'division_loan_out','quantity'=>$detail->qty,
                    'stock_before'=>$sourceBefore,'stock_after'=>$sourceBefore-$detail->qty,
                    'reference_type'=>RentalDivisi::class,'reference_id'=>$loan->id,
                    'created_by'=>auth()->id(),'notes'=>'Pinjaman divisi '.$loan->kode_pinjaman,
                ]);
                RentalStockMovement::create([
                    'accessory_id'=>$detail->accessories_id,'division_id'=>$loan->divisi_id,
                    'movement_type'=>'division_loan_in','quantity'=>$detail->qty,
                    'stock_before'=>$destinationBefore,'stock_after'=>$destinationBefore+$detail->qty,
                    'reference_type'=>RentalDivisi::class,'reference_id'=>$loan->id,
                    'created_by'=>auth()->id(),'notes'=>'Penerimaan pinjaman divisi '.$loan->kode_pinjaman,
                ]);
            }
            $loan->update(['status'=>'active','dispatched_by'=>auth()->id(),'dispatched_at'=>now()]);
        });
        OperationsNotifier::user($rentalDivisi->requester, 'Aset pinjaman dikirim', 'Aset untuk '.$rentalDivisi->kode_pinjaman.' telah diserahkan ke divisi tujuan.', route('rental-divisi.show',$rentalDivisi));
        return back()->with('status','Aset berhasil diserahkan ke divisi tujuan.');
    }

    public function returnLoan(RentalDivisi $rentalDivisi): RedirectResponse
    {
        abort_unless($rentalDivisi->status==='active',409);
        DB::transaction(function() use($rentalDivisi){
            $loan=RentalDivisi::whereKey($rentalDivisi->id)->lockForUpdate()->firstOrFail();
            foreach($loan->item_id??[] as $itemId){
                $item=RentalItem::whereKey($itemId)->lockForUpdate()->firstOrFail();
                if((int)$item->division_id!==(int)$loan->divisi_id || !in_array($item->status,['available','maintenance'],true)) throw ValidationException::withMessages(['items'=>'Item '.$item->serial_number.' belum siap dikembalikan atau lokasinya tidak sesuai.']);
                $item->update(['division_id'=>$loan->source_division_id,'status'=>$item->condition==='good'?'available':'maintenance']);
            }
            foreach($loan->details as $detail){
                $destination=RentalAccessoryStock::where('accessory_id',$detail->accessories_id)->where('division_id',$loan->divisi_id)->lockForUpdate()->firstOrFail();
                if($destination->available_quantity<$detail->qty) throw ValidationException::withMessages(['stock'=>'Stok pada divisi peminjam tidak mencukupi untuk pengembalian.']);
                $source=RentalAccessoryStock::firstOrCreate(
                    ['accessory_id'=>$detail->accessories_id,'division_id'=>$loan->source_division_id],
                    ['quantity'=>0,'reserved_quantity'=>0]
                );
                $source=RentalAccessoryStock::whereKey($source->id)->lockForUpdate()->firstOrFail();
                $destinationBefore=$destination->quantity;
                $sourceBefore=$source->quantity;
                $destination->decrement('quantity',$detail->qty);
                $source->increment('quantity',$detail->qty);
                $detail->update(['status'=>'returned','returned_qty'=>$detail->qty]);
                RentalStockMovement::create([
                    'accessory_id'=>$detail->accessories_id,'division_id'=>$loan->divisi_id,
                    'movement_type'=>'division_return_out','quantity'=>$detail->qty,
                    'stock_before'=>$destinationBefore,'stock_after'=>$destinationBefore-$detail->qty,
                    'reference_type'=>RentalDivisi::class,'reference_id'=>$loan->id,
                    'created_by'=>auth()->id(),'notes'=>'Pengembalian pinjaman '.$loan->kode_pinjaman,
                ]);
                RentalStockMovement::create([
                    'accessory_id'=>$detail->accessories_id,'division_id'=>$loan->source_division_id,
                    'movement_type'=>'division_return_in','quantity'=>$detail->qty,
                    'stock_before'=>$sourceBefore,'stock_after'=>$sourceBefore+$detail->qty,
                    'reference_type'=>RentalDivisi::class,'reference_id'=>$loan->id,
                    'created_by'=>auth()->id(),'notes'=>'Pengembalian pinjaman '.$loan->kode_pinjaman,
                ]);
            }
            $loan->update(['status'=>'returned','returned_by'=>auth()->id(),'returned_at'=>now()]);
        });
        OperationsNotifier::roles(['superAdmin','manager','admin'], 'Peminjaman divisi selesai', 'Aset pada '.$rentalDivisi->kode_pinjaman.' telah dikembalikan ke divisi asal.', route('rental-divisi.index'));
        OperationsNotifier::user($rentalDivisi->requester, 'Peminjaman divisi selesai', 'Seluruh aset '.$rentalDivisi->kode_pinjaman.' telah dikembalikan.', route('rental-divisi.show',$rentalDivisi));
        return back()->with('status','Peminjaman divisi berhasil dikembalikan.');
    }

    public function reject(RentalDivisi $rentalDivisi): RedirectResponse
    {
        abort_unless($rentalDivisi->status==='pending',409);
        $rentalDivisi->update(['status'=>'rejected','approved_by'=>auth()->id(),'approved_at'=>now()]);
        OperationsNotifier::user($rentalDivisi->requester, 'Pinjaman divisi ditolak', 'Permintaan '.$rentalDivisi->kode_pinjaman.' ditolak.', route('rental-divisi.show',$rentalDivisi), 'warning');
        return back()->with('status','Permintaan pinjaman divisi ditolak.');
    }
}
