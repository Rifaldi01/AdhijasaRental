<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Debt;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{
    public function store(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate([
            'bank_id' => ['nullable', 'exists:banks,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'recipient' => ['nullable', 'string', 'max:160'],
            'date_pay' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $rental) {
            $locked = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();
            $paid = (int) $locked->nominal_in + (int) $locked->debts()->sum('amount');
            $outstanding = max(0, (int) $locked->total_invoice - $paid);
            if ((int) $data['amount'] > $outstanding) {
                throw \Illuminate\Validation\ValidationException::withMessages(['amount' => 'Pembayaran melebihi sisa tagihan.']);
            }
            Debt::create($data + ['rental_id' => $locked->id, 'created_by' => auth()->id()]);
        });

        return back()->with('status', 'Pembayaran rental berhasil dicatat.');
    }

    public function destroy(Rental $rental, Debt $debt): RedirectResponse
    {
        abort_unless((int) $debt->rental_id === (int) $rental->id, 404);
        $debt->delete();
        return back()->with('status', 'Catatan pembayaran berhasil dihapus.');
    }
}
