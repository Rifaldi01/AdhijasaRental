<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->input('q'));
                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('no_identity', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create', ['customer' => new Customer()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['image'] = $this->storeImages($request);

        Customer::create($validated);

        return redirect()->route('customers.index')->with('status', 'Data customer berhasil ditambahkan.');
    }

    public function show(Customer $customer): View
    {
        $customer->loadCount('rentals');

        $rentals = method_exists($customer, 'rentals')
            ? $customer->rentals()->latest('id')->paginate(10)
            : collect();

        return view('customers.show', compact('customer', 'rentals'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $this->validated($request, $customer);
        $newImages = $this->storeImages($request);
        $validated['image'] = array_values(array_merge($customer->image ?? [], $newImages));

        $customer->update($validated);

        return redirect()->route('customers.index')->with('status', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('status', 'Customer berhasil diarsipkan.');
    }

    public function deleteImage(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate(['image' => ['required', 'string']]);
        $images = $customer->image ?? [];

        abort_unless(in_array($validated['image'], $images, true), 404);

        Storage::disk('public')->delete($validated['image']);
        $customer->update([
            'image' => array_values(array_filter($images, fn ($path) => $path !== $validated['image'])),
        ]);

        return back()->with('status', 'Foto identitas berhasil dihapus.');
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'no_identity' => [
                'required', 'string', 'min:10', 'max:40',
                Rule::unique('customers', 'no_identity')->ignore($customer?->id),
            ],
            'phone' => [
                'required', 'string', 'min:9', 'max:30',
                Rule::unique('customers', 'phone')->ignore($customer?->id),
            ],
            'phn' => [
                'nullable', 'string', 'max:30',
                Rule::unique('customers', 'phn')->ignore($customer?->id),
            ],
            'addres' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'array', 'max:8'],
            'image.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function storeImages(Request $request): array
    {
        $paths = [];

        foreach ($request->file('image', []) as $file) {
            $paths[] = $file->store('customers/identity', 'public');
        }

        return $paths;
    }
}
