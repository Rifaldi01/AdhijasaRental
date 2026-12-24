<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Bank;
use App\Models\Rental;
use App\Models\RentalAccessory;
use App\Models\RentalItem;
use App\Models\RentalDivision;
use App\Models\RentalAccessoryStock;
use App\Models\RentalStockMovement;
use App\Support\OperationsNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    public function index(Request $request): View
    {
        $rentals = Rental::query()
            ->with('customer')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->input('q'));
                $query->where(function ($sub) use ($term) {
                    $sub->where('no_inv', 'like', "%{$term}%")
                        ->orWhere('name_company', 'like', "%{$term}%")
                        ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', "%{$term}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('rentals.index', compact('rentals'));
    }

    public function create(): View
    {
        return view('rentals.form', [
            'rental' => new Rental(),
            'customers' => Customer::orderBy('name')->get(),
            'divisions' => RentalDivision::where('is_active', true)->orderBy('name')->get(),
            'items' => RentalItem::where('status', 'available')->orderBy('name')->get(),
            'accessories' => RentalAccessory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->ensureSelectedItemsAvailableInDivision($data);

        DB::transaction(function () use ($data, $request) {
            $rental = Rental::create([
                'customer_id' => $data['customer_id'],
                'division_id' => $data['division_id'],
                'item_id' => array_values(array_unique($data['item_id'])),
                'tgl_inv' => $data['tgl_inv'] ?? now()->toDateString(),
                'total_invoice' => (string) ($data['total_invoice'] ?? 0),
                'no_inv' => $data['no_inv'] ?: $this->invoiceNumber(),
                'name_company' => $data['name_company'] ?? null,
                'addres_company' => $data['addres_company'] ?? null,
                'phone_company' => $data['phone_company'] ?? null,
                'no_po' => $data['no_po'] ?? null,
                'nominal_in' => $data['nominal_in'] ?? 0,
                'diskon' => $data['diskon'] ?? 0,
                'fee' => $data['fee'] ?? 0,
                'ongkir' => $data['ongkir'] ?? 0,
                'date_start' => $data['date_start'],
                'date_end' => $data['date_end'],
                'status' => 0,
                'keterangan_item' => $data['keterangan_item'] ?? null,
                'keterangan_acces' => $data['keterangan_acces'] ?? null,
            ]);

            $rental->accessories()->sync($this->accessoryPivot($data));
        });

        OperationsNotifier::roles(['superAdmin','manager','admin'], 'Permintaan rental baru', 'Ada permintaan rental baru yang menunggu persetujuan.', route('rentals.index'));
        return redirect()->route('rentals.index')->with('status', 'Permintaan rental berhasil dibuat dan menunggu persetujuan.');
    }

    public function show(Rental $rental): View
    {
        $rental->load(['customer', 'accessories', 'debts.bank', 'problems']);
        $banks = Bank::orderBy('name')->get();
        $rentalItems = RentalItem::whereIn('id', $rental->item_id ?? [])->get();

        return view('rentals.show', compact('rental', 'rentalItems', 'banks'));
    }

    public function edit(Rental $rental): View
    {
        abort_unless($rental->status === 0, 403, 'Hanya rental yang belum disetujui yang dapat diubah.');

        return view('rentals.form', [
            'rental' => $rental->load('accessories'),
            'customers' => Customer::orderBy('name')->get(),
            'divisions' => RentalDivision::where('is_active', true)->orderBy('name')->get(),
            'items' => RentalItem::where(function ($query) use ($rental) {
                $query->where('status', 'available')->orWhereIn('id', $rental->item_id ?? []);
            })->orderBy('name')->get(),
            'accessories' => RentalAccessory::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Rental $rental): RedirectResponse
    {
        abort_unless($rental->status === 0, 403, 'Hanya rental yang belum disetujui yang dapat diubah.');
        $data = $this->validated($request, $rental);
        $this->ensureSelectedItemsAvailableInDivision($data);

        DB::transaction(function () use ($data, $rental) {
            $rental->update([
                'customer_id' => $data['customer_id'],
                'division_id' => $data['division_id'],
                'item_id' => array_values(array_unique($data['item_id'])),
                'tgl_inv' => $data['tgl_inv'] ?? $rental->tgl_inv,
                'total_invoice' => (string) ($data['total_invoice'] ?? 0),
                'no_inv' => $data['no_inv'] ?: $rental->no_inv,
                'name_company' => $data['name_company'] ?? null,
                'addres_company' => $data['addres_company'] ?? null,
                'phone_company' => $data['phone_company'] ?? null,
                'no_po' => $data['no_po'] ?? null,
                'nominal_in' => $data['nominal_in'] ?? 0,
                'diskon' => $data['diskon'] ?? 0,
                'fee' => $data['fee'] ?? 0,
                'ongkir' => $data['ongkir'] ?? 0,
                'date_start' => $data['date_start'],
                'date_end' => $data['date_end'],
                'keterangan_item' => $data['keterangan_item'] ?? null,
                'keterangan_acces' => $data['keterangan_acces'] ?? null,
            ]);
            $rental->accessories()->sync($this->accessoryPivot($data));
        });

        return redirect()->route('rentals.show', $rental)->with('status', 'Data rental berhasil diperbarui.');
    }

    public function approve(Rental $rental): RedirectResponse
    {
        DB::transaction(function () use ($rental) {
            $rental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();
            if ($rental->status !== 0) {
                throw ValidationException::withMessages(['rental' => 'Rental ini sudah diproses.']);
            }

            $itemIds = array_values(array_unique($rental->item_id ?? []));
            $items = RentalItem::with('division')->whereIn('id', $itemIds)->lockForUpdate()->get();

            if ($items->count() !== count($itemIds)) {
                $foundIds = $items->pluck('id')->all();
                $missingIds = array_values(array_diff($itemIds, $foundIds));
                throw ValidationException::withMessages([
                    'item_id' => 'Item rental tidak ditemukan atau sudah diarsipkan (ID: '.implode(', ', $missingIds).'). Perbarui daftar item rental terlebih dahulu.',
                ]);
            }

            $unavailableItems = $items->filter(fn ($item) => $item->status !== 'available');
            if ($unavailableItems->isNotEmpty()) {
                $details = $unavailableItems->map(fn ($item) => $item->name.' ('.$item->serial_number.') berstatus '.$item->status)->implode('; ');
                throw ValidationException::withMessages(['item_id' => 'Item tidak dapat disetujui karena sedang tidak tersedia: '.$details.'.']);
            }

            $wrongDivisionItems = $items->filter(fn ($item) => (int) $item->division_id !== (int) $rental->division_id);
            if ($wrongDivisionItems->isNotEmpty()) {
                $details = $wrongDivisionItems->map(fn ($item) => $item->name.' ('.$item->serial_number.') berada di divisi '.($item->division?->name ?? 'belum ditentukan'))->implode('; ');
                throw ValidationException::withMessages(['item_id' => 'Divisi item tidak sesuai dengan divisi pada rental. Item bermasalah: '.$details.'. Silakan edit rental dan pilih item dari divisi yang benar atau lakukan transfer barang terlebih dahulu.']);
            }

            foreach ($items as $item) {
                $item->update(['status' => 'rented']);
            }

            foreach ($rental->accessories as $accessory) {
                $locked = RentalAccessory::whereKey($accessory->id)->lockForUpdate()->firstOrFail();
                $qty = (int) $accessory->pivot->quantity;
                if ($locked->stock < $qty) {
                    throw ValidationException::withMessages(['accessories' => "Stok {$locked->name} tidak mencukupi."]);
                }
                $stock = RentalAccessoryStock::where('accessory_id', $locked->id)
                    ->where('division_id', $rental->division_id)->lockForUpdate()->first();
                if (! $stock || $stock->available_quantity < $qty) {
                    throw ValidationException::withMessages(['accessories' => "Stok {$locked->name} di divisi rental tidak mencukupi."]);
                }
                $before = $stock->quantity;
                $stock->decrement('quantity', $qty);
                $locked->decrement('stock', $qty);
                RentalStockMovement::create([
                    'accessory_id' => $locked->id,
                    'division_id' => $rental->division_id,
                    'movement_type' => 'rental_out',
                    'quantity' => $qty,
                    'stock_before' => $before,
                    'stock_after' => $before - $qty,
                    'reference_type' => Rental::class,
                    'reference_id' => $rental->id,
                    'created_by' => auth()->id(),
                    'notes' => 'Pengeluaran accessories untuk rental '.$rental->no_inv,
                ]);
            }

            $rental->update(['status' => 1]);
        });

        OperationsNotifier::roles(['gudang'], 'Rental disetujui', 'Rental telah disetujui dan perlu dipersiapkan.', route('rentals.index'));
        return back()->with('status', 'Rental disetujui. Stok item dan accessories telah diperbarui.');
    }

    public function returnRental(Rental $rental): RedirectResponse
    {
        DB::transaction(function () use ($rental) {
            $rental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();
            if (! in_array($rental->status, [1, 2], true)) {
                throw ValidationException::withMessages(['rental' => 'Hanya rental aktif atau terlambat yang dapat dikembalikan.']);
            }

            $items = RentalItem::whereIn('id', $rental->item_id ?? [])->lockForUpdate()->get();
            foreach ($items as $item) {
                $item->update(['status' => $item->condition === 'good' ? 'available' : 'maintenance']);
            }

            foreach ($rental->accessories as $accessory) {
                $locked = RentalAccessory::whereKey($accessory->id)->lockForUpdate()->firstOrFail();
                $qty = (int) $accessory->pivot->quantity;
                $stock = RentalAccessoryStock::where('accessory_id', $locked->id)
                    ->where('division_id', $rental->division_id)->lockForUpdate()->first();
                if (! $stock) {
                    $stock = RentalAccessoryStock::create([
                        'accessory_id' => $locked->id, 'division_id' => $rental->division_id,
                        'quantity' => 0, 'reserved_quantity' => 0,
                    ]);
                }
                $before = $stock->quantity;
                $stock->increment('quantity', $qty);
                $locked->increment('stock', $qty);
                RentalStockMovement::create([
                    'accessory_id' => $locked->id,
                    'division_id' => $rental->division_id,
                    'movement_type' => 'rental_return',
                    'quantity' => $qty,
                    'stock_before' => $before,
                    'stock_after' => $before + $qty,
                    'reference_type' => Rental::class,
                    'reference_id' => $rental->id,
                    'created_by' => auth()->id(),
                    'notes' => 'Pengembalian accessories dari rental '.$rental->no_inv,
                ]);
            }

            $rental->update(['status' => 3]);
        });

        OperationsNotifier::roles(['superAdmin','manager','admin'], 'Rental selesai', 'Pengembalian rental telah diproses.', route('rentals.index'));
        return back()->with('status', 'Rental selesai dan seluruh stok telah dikembalikan.');
    }

    public function destroy(Rental $rental): RedirectResponse
    {
        abort_unless($rental->status === 0, 403, 'Rental yang sudah disetujui tidak dapat dihapus.');

        $rental->delete();

        return redirect()->route('rentals.index')->with('status', 'Permintaan rental berhasil diarsipkan.');
    }

    private function validated(Request $request, ?Rental $rental = null): array
    {
        return $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'division_id' => ['required', 'exists:rental_divisions,id'],
            'item_id' => ['required', 'array', 'min:1'],
            'item_id.*' => ['required', 'distinct', 'exists:rental_items,id'],
            'accessories' => ['nullable', 'array'],
            'accessories.*.id' => ['required', 'exists:rental_accessories,id'],
            'accessories.*.quantity' => ['required', 'integer', 'min:0'],
            'tgl_inv' => ['nullable', 'date'],
            'no_inv' => ['nullable', 'string', 'max:80'],
            'name_company' => ['nullable', 'string', 'max:160'],
            'addres_company' => ['nullable', 'string', 'max:2000'],
            'phone_company' => ['nullable', 'string', 'max:30'],
            'no_po' => ['nullable', 'string', 'max:100'],
            'nominal_in' => ['nullable', 'integer', 'min:0'],
            'total_invoice' => ['nullable', 'numeric', 'min:0'],
            'diskon' => ['nullable', 'integer', 'min:0'],
            'fee' => ['nullable', 'integer', 'min:0'],
            'ongkir' => ['nullable', 'integer', 'min:0'],
            'date_start' => ['required', 'date'],
            'date_end' => ['required', 'date', 'after_or_equal:date_start'],
            'keterangan_item' => ['nullable', 'string', 'max:2000'],
            'keterangan_acces' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function ensureSelectedItemsAvailableInDivision(array $data): void
    {
        $items = RentalItem::whereIn('id', $data['item_id'])->get();
        $invalid = $items->filter(fn ($item) =>
            $item->status !== 'available' ||
            (int) $item->division_id !== (int) $data['division_id']
        );

        if ($invalid->isNotEmpty()) {
            $details = $invalid->map(function ($item) {
                $reason = $item->status !== 'available'
                    ? 'status '.$item->status
                    : 'berada di divisi lain';
                return $item->name.' ('.$item->serial_number.') - '.$reason;
            })->implode('; ');

            throw ValidationException::withMessages([
                'item_id' => 'Item yang dipilih harus berstatus tersedia dan berada di divisi peminjaman. Periksa: '.$details.'.',
            ]);
        }
    }

    private function accessoryPivot(array $data): array
    {
        $pivot = [];
        foreach ($data['accessories'] ?? [] as $row) {
            $id = (int) $row['id'];
            $quantity = (int) $row['quantity'];
            if ($quantity < 1) {
                continue;
            }
            $pivot[$id] = ['quantity' => ($pivot[$id]['quantity'] ?? 0) + $quantity];
        }

        return $pivot;
    }

    private function invoiceNumber(): string
    {
        return 'RNT-'.now()->format('Ymd').'-'.strtoupper(substr((string) str()->uuid(), 0, 8));
    }
}
