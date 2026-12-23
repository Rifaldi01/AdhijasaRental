<?php

namespace App\Http\Controllers;

use App\Models\RentalDivision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalDivisionController extends Controller
{
    public function index(): View
    {
        $divisions = RentalDivision::withCount(['items', 'accessoryStocks'])->orderBy('name')->paginate(20);
        return view('divisions.index', compact('divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:rental_divisions,code'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
        ]);
        RentalDivision::create($data);
        return back()->with('status', 'Divisi berhasil ditambahkan.');
    }

    public function update(Request $request, RentalDivision $division): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('rental_divisions', 'code')->ignore($division->id)],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);
        $division->update($data);
        return back()->with('status', 'Divisi berhasil diperbarui.');
    }

    public function destroy(RentalDivision $division): RedirectResponse
    {
        abort_if($division->items()->exists() || $division->accessoryStocks()->exists(), 409, 'Divisi masih memiliki aset atau stok.');
        $division->delete();
        return back()->with('status', 'Divisi berhasil diarsipkan.');
    }
}
