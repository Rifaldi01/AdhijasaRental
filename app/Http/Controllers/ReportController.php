<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters=$request->validate([
            'from'=>['nullable','date'],
            'to'=>['nullable','date','after_or_equal:from'],
        ]);
        $rentals=Rental::with(['customer','division'])
            ->when($filters['from']??null,fn($q,$date)=>$q->whereDate('date_start','>=',$date))
            ->when($filters['to']??null,fn($q,$date)=>$q->whereDate('date_start','<=',$date))
            ->latest('date_start')->paginate(20)->withQueryString();
        $services=Service::with('customer')
            ->when($filters['from']??null,fn($q,$date)=>$q->whereDate('date_service','>=',$date))
            ->when($filters['to']??null,fn($q,$date)=>$q->whereDate('date_service','<=',$date))
            ->latest('date_service')->get();

        $rentalQuery=Rental::query()
            ->when($filters['from']??null,fn($q,$date)=>$q->whereDate('date_start','>=',$date))
            ->when($filters['to']??null,fn($q,$date)=>$q->whereDate('date_start','<=',$date));
        $serviceQuery=Service::query()
            ->when($filters['from']??null,fn($q,$date)=>$q->whereDate('date_service','>=',$date))
            ->when($filters['to']??null,fn($q,$date)=>$q->whereDate('date_service','<=',$date));

        $stats=[
            'rental_count'=>(clone $rentalQuery)->count(),
            'rental_revenue'=>(clone $rentalQuery)->sum('total_invoice'),
            'service_count'=>(clone $serviceQuery)->count(),
            'service_revenue'=>(clone $serviceQuery)->sum('total_invoice'),
            'rental_paid'=>(clone $rentalQuery)->sum('nominal_in') + DB::table('debts')->whereIn('rental_id',(clone $rentalQuery)->select('id'))->sum('amount'),
            'service_paid'=>(clone $serviceQuery)->sum('nominal_in') + DB::table('debt_servics')->whereIn('service_id',(clone $serviceQuery)->select('id'))->sum('amount'),
        ];

        return view('reports.index',compact('rentals','services','stats','filters'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters=$request->validate(['from'=>['nullable','date'],'to'=>['nullable','date','after_or_equal:from']]);
        return response()->streamDownload(function() use($filters){
            $out=fopen('php://output','w');
            fputcsv($out,['Jenis','Nomor','Tanggal','Customer','Divisi/Item','Total Tagihan','Status']);
            Rental::with(['customer','division'])
                ->when($filters['from']??null,fn($q,$d)=>$q->whereDate('date_start','>=',$d))
                ->when($filters['to']??null,fn($q,$d)=>$q->whereDate('date_start','<=',$d))
                ->orderBy('date_start')->chunk(200,function($rows) use($out){
                    foreach($rows as $row) fputcsv($out,['Rental',$row->no_inv,$row->date_start?->format('Y-m-d'),$row->customer?->name,$row->division?->name,$row->total_invoice,$row->status]);
                });
            Service::with('customer')
                ->when($filters['from']??null,fn($q,$d)=>$q->whereDate('date_service','>=',$d))
                ->when($filters['to']??null,fn($q,$d)=>$q->whereDate('date_service','<=',$d))
                ->orderBy('date_service')->chunk(200,function($rows) use($out){
                    foreach($rows as $row) fputcsv($out,['Service',$row->invoice_number,$row->date_service?->format('Y-m-d'),$row->customer?->name,$row->item_name,$row->total_invoice,$row->status]);
                });
            fclose($out);
        },'adhijasa-laporan-operasional.csv',['Content-Type'=>'text/csv']);
    }
}
