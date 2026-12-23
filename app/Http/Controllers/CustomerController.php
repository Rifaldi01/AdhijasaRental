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
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = trim($request->string('search')->toString());
                $query->where(function ($builder) use ($term) {
                    $builder->where('name', 'like', "%{$term}%")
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
        $validated = $this->validatedData($request);
        $validated['image'] = $this->storeImages($request);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('status', 'Data customer berhasil ditambahkan.');
    }

    public function show(Customer $customer): View
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $this->validatedData($request, $customer);
        $images = $customer->image ?? [];
        $images = array_values(array_merge($images, $this->storeImages($request)));
        $validated['image'] = $images;

        $customer->update($validated);

        return redirect()->route('customers.show', $customer)
            ->with('status', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('status', 'Customer berhasil diarsipkan.');
    }

    public function deleteImage(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'string'],
        ]);

        $images = $customer->image ?? [];
        abort_unless(in_array($validated['image'], $images, true), 404);

        Storage::disk('public')->delete($validated['image']);
        $customer->update([
            'image' => array_values(array_filter($images, fn ($path) => $path !== $validated['image'])),
        ]);

        return back()->with('status', 'Foto identitas berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'no_identity' => [
                'required', 'string', 'min:8', 'max:40',
                Rule::unique('customers', 'no_identity')->ignore($customer?->id),
            ],
            'phone' => [
                'required', 'string', 'min:8', 'max:25',
                Rule::unique('customers', 'phone')->ignore($customer?->id),
            ],
            'phn' => [
                'nullable', 'string', 'max:25',
                Rule::unique('customers', 'phn')->ignore($customer?->id),
            ],
            'addres' => ['required', 'string', 'max:2000'],
            'images' => ['sometimes', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'no_identity.unique' => 'Nomor identitas sudah digunakan customer lain.',
            'phone.unique' => 'Nomor telepon sudah digunakan customer lain.',
            'phn.unique' => 'Nomor WhatsApp sudah digunakan customer lain.',
            'images.*.max' => 'Setiap foto maksimal berukuran 5 MB.',
        ]);
    }

    private function storeImages(Request $request): array
    {
        $paths = [];

        foreach ($request->file('images', []) as $image) {
            $paths[] = $image->store('customers/identity', 'public');
        }

        return $paths;
    }
}
