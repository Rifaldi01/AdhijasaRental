<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceAccessory;
use App\Models\RentalAccessory;
use App\Models\RentalAccessoryStock;
use App\Models\RentalDivision;
use App\Models\RentalStockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class MaintenanceAccessoryController extends Controller
{
    public function index(): View
    {
        $records=MaintenanceAccessory::with(['accessory','division'])->latest()->paginate(20);
        return view('maintenance-accessories.index',compact('records'));
    }
    public function create(): View
    {
        return view('maintenance-accessories.form',[
            'accessories'=>RentalAccessory::where('is_active',true)->orderBy('name')->get(),
            'divisions'=>RentalDivision::where('is_active',true)->orderBy('name')->get(),
        ]);
    }
    public function store(Request $request): RedirectResponse
    {
        $data=$request->validate([
            'accessory_id'=>['required','exists:rental_accessories,id'],
            'division_id'=>['required','exists:rental_divisions,id'],
            'quantity'=>['required','integer','min:1'],
            'description'=>['nullable','string','max:1000'],
        ]);
        DB::transaction(function() use($data){
            $accessory=RentalAccessory::whereKey($data['accessory_id'])->lockForUpdate()->firstOrFail();
            $stock=RentalAccessoryStock::where('accessory_id',$accessory->id)->where('division_id',$data['division_id'])->lockForUpdate()->first();
            if(!$stock || $stock->available_quantity < $data['quantity']) throw ValidationException::withMessages(['quantity'=>'Stok divisi tidak mencukupi.']);
            $before=$stock->quantity;
            $stock->decrement('quantity',$data['quantity']);
            $accessory->decrement('stock',$data['quantity']);
            $record=MaintenanceAccessory::create($data+['status'=>'open','created_by'=>auth()->id()]);
            RentalStockMovement::create([
                'accessory_id'=>$accessory->id,'division_id'=>$stock->division_id,'movement_type'=>'maintenance_out',
                'quantity'=>$data['quantity'],'stock_before'=>$before,'stock_after'=>$before-$data['quantity'],
                'reference_type'=>MaintenanceAccessory::class,'reference_id'=>$record->id,'created_by'=>auth()->id(),
                'notes'=>'Accessories masuk maintenance: '.$record->description,
            ]);
        });
        return redirect()->route('maintenance-accessories.index')->with('status','Accessories berhasil masuk maintenance.');
    }
    public function complete(MaintenanceAccessory $maintenanceAccessory): RedirectResponse
    {
        abort_unless($maintenanceAccessory->status==='open',409);
        DB::transaction(function() use($maintenanceAccessory){
            $record=MaintenanceAccessory::whereKey($maintenanceAccessory->id)->lockForUpdate()->firstOrFail();
            $accessory=RentalAccessory::whereKey($record->accessory_id)->lockForUpdate()->firstOrFail();
            $stock=RentalAccessoryStock::where('accessory_id',$accessory->id)->where('division_id',$record->division_id)->lockForUpdate()->firstOrFail();
            $before=$stock->quantity;
            $stock->increment('quantity',$record->quantity);
            $accessory->increment('stock',$record->quantity);
            $record->update(['status'=>'completed','completed_at'=>now(),'completed_by'=>auth()->id()]);
            RentalStockMovement::create([
                'accessory_id'=>$accessory->id,'division_id'=>$stock->division_id,'movement_type'=>'maintenance_return',
                'quantity'=>$record->quantity,'stock_before'=>$before,'stock_after'=>$before+$record->quantity,
                'reference_type'=>MaintenanceAccessory::class,'reference_id'=>$record->id,'created_by'=>auth()->id(),
                'notes'=>'Accessories selesai maintenance.',
            ]);
        });
        return back()->with('status','Accessories selesai maintenance dan stok dikembalikan.');
    }
}
