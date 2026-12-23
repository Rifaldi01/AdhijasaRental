<?php

namespace App\Http\Controllers;

use App\Models\RentalCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalCategoryController extends Controller
{
    public function index(): View
    {
        $categories = RentalCategory::withCount(['accessories', 'items'])->orderBy('name')->paginate(20);
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
        ]);
        $base = Str::slug($data['name']);
        $slug = $base;
        $i = 1;
        while (RentalCategory::where('slug', $slug)->exists()) $slug = $base.'-'.(++$i);
        RentalCategory::create(['name' => $data['name'], 'slug' => $slug, 'description' => $data['description'] ?? null]);
        return back()->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, RentalCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('rental_categories','name')->ignore($category->id)],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $category->update($data);
        return back()->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(RentalCategory $category): RedirectResponse
    {
        abort_if($category->accessories()->exists() || $category->items()->exists(), 409, 'Kategori masih digunakan oleh inventaris.');
        $category->delete();
        return back()->with('status', 'Kategori berhasil diarsipkan.');
    }
}
