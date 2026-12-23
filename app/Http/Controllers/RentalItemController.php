<?php

namespace App\Http\Controllers;

use App\Models\RentalCategory;
use App\Models\RentalDivision;
use App\Models\RentalItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalItemController extends Controller
{
    public function index(Request $request): View
    {
        $items = RentalItem::with(['category', 'division'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->input('q'));
                $query->where(fn ($sub) => $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('serial_number', 'like', "%{$term}%")
                    ->orWhere('asset_code', 'like', "%{$term}%"));
            })
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create(): View
    {
        return view('items.form', [
            'item' => new RentalItem(),
            'categories' => RentalCategory::orderBy('name')->get(),
            'divisions' => RentalDivision::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('rental/items', 'public');
        }
        RentalItem::create($data);

        return redirect()->route('items.index')->with('status', 'Item berhasil ditambahkan.');
    }

    public function edit(RentalItem $item): View
    {
        abort_unless(in_array($item->status, ['available','maintenance','retired'], true), 403, 'Item sedang dirental atau transfer.');
        return view('items.form', [
            'item' => $item,
            'categories' => RentalCategory::orderBy('name')->get(),
            'divisions' => RentalDivision::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, RentalItem $item): RedirectResponse
    {
        abort_unless(in_array($item->status, ['available','maintenance','retired'], true), 403, 'Item sedang dirental atau transfer.');
        $data = $this->validated($request, $item);
        if ($request->hasFile('image')) {
            if ($item->image_path) Storage::disk('public')->delete($item->image_path);
            $data['image_path'] = $request->file('image')->store('rental/items', 'public');
        }
        $item->update($data);

        return redirect()->route('items.index')->with('status', 'Item berhasil diperbarui.');
    }

    public function destroy(RentalItem $item): RedirectResponse
    {
        abort_unless($item->status === 'available', 409, 'Item hanya dapat diarsipkan ketika tersedia.');
        $item->delete();

        return redirect()->route('items.index')->with('status', 'Item berhasil diarsipkan.');
    }

    private function validated(Request $request, ?RentalItem $item = null): array
    {
        return $request->validate([
            'asset_code' => ['required', 'string', 'max:60', Rule::unique('rental_items', 'asset_code')->ignore($item?->id)],
            'name' => ['required', 'string', 'max:160'],
            'serial_number' => ['required', 'string', 'max:120', Rule::unique('rental_items', 'serial_number')->ignore($item?->id)],
            'category_id' => ['nullable', 'exists:rental_categories,id'],
            'division_id' => ['nullable', 'exists:rental_divisions,id'],
            'condition' => ['required', 'in:good,minor_damage,damaged'],
            'status' => ['nullable', 'in:available,maintenance,retired'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }
}
