<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankController extends Controller
{
    public function index(): View
    {
        $banks=Bank::orderBy('name')->paginate(20);
        return view('banks.index',compact('banks'));
    }
    public function store(Request $request): RedirectResponse
    {
        $data=$request->validate(['name'=>['required','string','max:120'],'code'=>['required','string','max:40','unique:banks,code']]);
        Bank::create($data);
        return back()->with('status','Bank berhasil ditambahkan.');
    }
    public function destroy(Bank $bank): RedirectResponse
    {
        abort_if($bank->debts()->exists(),409,'Bank masih digunakan dalam pembayaran.');
        $bank->delete();
        return back()->with('status','Bank berhasil dihapus.');
    }
}
