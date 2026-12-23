<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $count = static function (string $table): int {
            return Schema::hasTable($table) ? DB::table($table)->count() : 0;
        };

        $lowStock = 0;
        if (Schema::hasTable('rental_accessories')) {
            $lowStock = DB::table('rental_accessories')
                ->whereNull('deleted_at')
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->count();
        }

        $availableItems = 0;
        if (Schema::hasTable('rental_items')) {
            $availableItems = DB::table('rental_items')
                ->whereNull('deleted_at')
                ->where('status', 'available')
                ->count();
        }

        $recentTransfers = collect();
        if (Schema::hasTable('rental_transfers')) {
            $recentTransfers = DB::table('rental_transfers')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get();
        }

        return view('dashboard.index', [
            'stats' => [
                'accessories' => $count('rental_accessories'),
                'items' => $count('rental_items'),
                'available_items' => $availableItems,
                'divisions' => $count('rental_divisions'),
                'low_stock' => $lowStock,
                'pending_transfers' => Schema::hasTable('rental_transfers')
                    ? DB::table('rental_transfers')->where('status', 'pending')->count()
                    : 0,
            ],
            'recentTransfers' => $recentTransfers,
        ]);
    }
}
