<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Bank;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::with('customer')->latest()->paginate(20);
        return view('services.index', compact('services'));
    }

    public function show(Service $service): View
    {
        $service->load(['customer','debtPayments.bank']);
        $banks=Bank::orderBy('name')->get();
        return view('services.show',compact('service','banks'));
    }

    public function create(): View
    {
        return view('services.form', ['customers'=>Customer::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id'=>['required','exists:customers,id'],
            'item_name'=>['required','string','max:160'],
            'serial_number'=>['nullable','string','max:120'],
            'description'=>['required','string','max:2000'],
            'type'=>['required','string','max:60'],
            'service_type'=>['required','string','max:80'],
            'total_invoice'=>['required','integer','min:0'],
            'nominal_in'=>['required','integer','min:0','lte:total_invoice'],
            'discount'=>['nullable','integer','min:0'],
            'replacement_cost'=>['nullable','integer','min:0'],
            'shipping_cost'=>['nullable','integer','min:0'],
            'date_service'=>['required','date'],
            'invoice_date'=>['required','date'],
        ]);
        $customer=Customer::findOrFail($data['customer_id']);
        $data['customer_name']=$customer->name;
        $data['phone']=$customer->phone;
        $data['invoice_number']='SRV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        $data['status']='pending';
        Service::create($data);

        return redirect()->route('services.index')->with('status','Penerimaan service berhasil dicatat.');
    }

    public function updateStatus(Request $request, Service $service): RedirectResponse
    {
        $data=$request->validate(['status'=>['required','in:in_progress,completed,cancelled']]);
        $service->update([
            'status'=>$data['status'],
            'date_finish'=>$data['status']==='completed' ? now()->toDateString() : $service->date_finish,
        ]);
        return back()->with('status','Status service berhasil diperbarui.');
    }
}
