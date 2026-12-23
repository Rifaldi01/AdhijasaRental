<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProblemController extends Controller
{
    public function index(): View
    {
        $problems = Problem::with(['rental.customer','reporter','resolver'])->latest()->paginate(20);
        return view('problems.index', compact('problems'));
    }

    public function store(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate(['description' => ['required','string','max:2000']]);
        Problem::create([
            'rental_id' => $rental->id, 'description' => $data['description'],
            'status' => 'open', 'reported_by' => auth()->id(),
        ]);
        if ($rental->status === 1) $rental->update(['status' => 2]);
        return back()->with('status', 'Kendala rental berhasil dicatat.');
    }

    public function resolve(Problem $problem): RedirectResponse
    {
        $problem->update(['status' => 'resolved', 'resolved_at' => now(), 'resolved_by' => auth()->id()]);
        return back()->with('status', 'Kendala berhasil ditandai selesai.');
    }
}
