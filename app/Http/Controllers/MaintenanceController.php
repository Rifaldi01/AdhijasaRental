<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\RentalItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function index(): View
    {
        $maintenances = Maintenance::with(['item','reporter','completer'])->latest()->paginate(20);
        return view('maintenances.index', compact('maintenances'));
    }

    public function create(): View
    {
        $items = RentalItem::whereIn('status', ['available','maintenance'])->orderBy('name')->get();
        return view('maintenances.form', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required','exists:rental_items,id'],
            'description' => ['required','string','max:2000'],
        ]);
        $item = RentalItem::findOrFail($data['item_id']);
        abort_unless($item->status === 'available', 409, 'Item tidak tersedia untuk maintenance baru.');
        Maintenance::create($data + ['status'=>'open','reported_by'=>auth()->id()]);
        $item->update(['status'=>'maintenance']);

        return redirect()->route('maintenances.index')->with('status','Tiket maintenance berhasil dibuat.');
    }

    public function start(Maintenance $maintenance): RedirectResponse
    {
        abort_unless($maintenance->status === 'open', 409);
        $maintenance->update(['status'=>'in_progress','started_at'=>now()]);
        return back()->with('status','Maintenance dimulai.');
    }

    public function complete(Maintenance $maintenance): RedirectResponse
    {
        abort_unless(in_array($maintenance->status,['open','in_progress'],true),409);
        $maintenance->update(['status'=>'completed','completed_at'=>now(),'completed_by'=>auth()->id()]);
        $item = $maintenance->item;
        $item->update(['status' => $item->condition === 'good' ? 'available' : 'maintenance']);
        return back()->with('status','Maintenance ditandai selesai.');
    }
}
