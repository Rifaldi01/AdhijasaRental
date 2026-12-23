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
        if (
            Schema::hasTable('rental_accessories')
            && Schema::hasColumn('rental_accessories', 'stock')
            && Schema::hasColumn('rental_accessories', 'minimum_stock')
        ) {
            $query = DB::table('rental_accessories')
                ->whereColumn('stock', '<=', 'minimum_stock');

            if (Schema::hasColumn('rental_accessories', 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            $lowStock = $query->count();
        }

        $availableItems = 0;
        if (Schema::hasTable('rental_items') && Schema::hasColumn('rental_items', 'status')) {
            $query = DB::table('rental_items')->where('status', 'available');

            if (Schema::hasColumn('rental_items', 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            $availableItems = $query->count();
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
                'customers' => $count('customers'),
                'rentals' => $count('rentals'),
                'accessories' => $count('rental_accessories'),
                'items' => $count('rental_items'),
                'available_items' => $availableItems,
                'divisions' => $count('rental_divisions'),
                'low_stock' => $lowStock,
                'pending_division_loans' => Schema::hasTable('rental_divisis') && Schema::hasColumn('rental_divisis', 'status')
                    ? DB::table('rental_divisis')->where('status', 'pending')->count()
                    : 0,
                'pending_transfers' => Schema::hasTable('rental_transfers')
                    && Schema::hasColumn('rental_transfers', 'status')
                        ? DB::table('rental_transfers')->where('status', 'pending')->count()
                        : 0,
            ],
            'recentTransfers' => $recentTransfers,
        ]);
    }
}
