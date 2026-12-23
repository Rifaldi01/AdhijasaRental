<?php

namespace App\Http\Controllers;

use App\Models\RentalAccessory;
use App\Models\RentalStockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RentalAccessoryController extends Controller
{
    public function index(): View
    {
        $accessories = RentalAccessory::with('category')->orderBy('name')->paginate(20);
        return view('accessories.index', compact('accessories'));
    }

    public function create(): View
    {
        return view('accessories.form', ['accessory' => new RentalAccessory()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:rental_accessories,code'],
            'name' => ['required', 'string', 'max:160'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data) {
            $initial = (int) $data['stock'];
            $accessory = RentalAccessory::create($data);
            if ($initial > 0) {
                RentalStockMovement::create([
                    'accessory_id' => $accessory->id, 'division_id' => null,
                    'movement_type' => 'opening', 'quantity' => $initial,
                    'stock_before' => 0, 'stock_after' => $initial,
                    'reference_type' => RentalAccessory::class, 'reference_id' => $accessory->id,
                    'created_by' => auth()->id(), 'notes' => 'Stok awal saat pembuatan accessories.',
                ]);
            }
        });

        return redirect()->route('accessories.index')->with('status', 'Accessories berhasil ditambahkan.');
    }

    public function edit(RentalAccessory $accessory): View
    {
        return view('accessories.form', compact('accessory'));
    }

    public function update(Request $request, RentalAccessory $accessory): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:rental_accessories,code,'.$accessory->id],
            'name' => ['required', 'string', 'max:160'],
            'unit' => ['required', 'string', 'max:30'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);
        $accessory->update($data);

        return redirect()->route('accessories.index')->with('status', 'Accessories berhasil diperbarui.');
    }

    public function adjustStock(Request $request, RentalAccessory $accessory): RedirectResponse
    {
        $data = $request->validate([
            'direction' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data, $accessory) {
            $locked = RentalAccessory::whereKey($accessory->id)->lockForUpdate()->firstOrFail();
            $before = $locked->stock;
            $qty = (int) $data['quantity'];
            if ($data['direction'] === 'out' && $before < $qty) {
                throw \Illuminate\Validation\ValidationException::withMessages(['quantity' => 'Stok tidak mencukupi.']);
            }
            $after = $data['direction'] === 'in' ? $before + $qty : $before - $qty;
            $locked->update(['stock' => $after]);
            RentalStockMovement::create([
                'accessory_id' => $locked->id, 'division_id' => null,
                'movement_type' => $data['direction'] === 'in' ? 'adjustment_in' : 'adjustment_out',
                'quantity' => $qty, 'stock_before' => $before, 'stock_after' => $after,
                'reference_type' => RentalAccessory::class, 'reference_id' => $locked->id,
                'created_by' => auth()->id(), 'notes' => $data['notes'],
            ]);
        });

        return back()->with('status', 'Stok berhasil disesuaikan dan tercatat di riwayat.');
    }

    public function destroy(RentalAccessory $accessory): RedirectResponse
    {
        abort_if($accessory->movements()->exists(), 409, 'Accessories memiliki riwayat stok; nonaktifkan, jangan hapus.');
        $accessory->delete();
        return redirect()->route('accessories.index')->with('status', 'Accessories berhasil diarsipkan.');
    }
}
