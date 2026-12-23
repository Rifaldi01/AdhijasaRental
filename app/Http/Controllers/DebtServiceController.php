<?php

namespace App\Http\Controllers;

use App\Models\DebtService;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DebtServiceController extends Controller
{
    public function store(Request $request, Service $service): RedirectResponse
    {
        $data=$request->validate([
            'bank_id'=>['nullable','exists:banks,id'],
            'amount'=>['required','integer','min:1'],
            'recipient'=>['nullable','string','max:160'],
            'date_pay'=>['required','date'],
            'description'=>['nullable','string','max:1000'],
        ]);
        DB::transaction(function() use($data,$service){
            $locked=Service::whereKey($service->id)->lockForUpdate()->firstOrFail();
            $paid=(int)$locked->nominal_in+(int)$locked->debtPayments()->sum('amount');
            $balance=max(0,(int)$locked->total_invoice-$paid);
            if((int)$data['amount']>$balance) throw ValidationException::withMessages(['amount'=>'Pembayaran melebihi sisa tagihan service.']);
            DebtService::create($data+['service_id'=>$locked->id,'created_by'=>auth()->id()]);
        });
        return back()->with('status','Pembayaran service berhasil dicatat.');
    }

    public function destroy(Service $service, DebtService $payment): RedirectResponse
    {
        abort_unless((int)$payment->service_id===(int)$service->id,404);
        $payment->delete();
        return back()->with('status','Pembayaran service berhasil dihapus.');
    }
}
