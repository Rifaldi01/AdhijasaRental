<?php

namespace App\Http\Controllers;

use App\Models\RentalStockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalStockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $movements = RentalStockMovement::with(['accessory', 'creator', 'division'])
            ->when($request->filled('accessory_id'), fn ($q) => $q->where('accessory_id', $request->integer('accessory_id')))
            ->when($request->filled('type'), fn ($q) => $q->where('movement_type', $request->input('type')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('to')))
            ->latest()->paginate(30)->withQueryString();

        return view('stock-movements.index', compact('movements'));
    }
}
