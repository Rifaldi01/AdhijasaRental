<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Rental;
use App\Models\Problem;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('rentals:mark-overdue', function () {
    $rentals = Rental::where('status', 1)
        ->whereDate('date_end', '<', now()->toDateString())
        ->get();

    foreach ($rentals as $rental) {
        $rental->update(['status' => 2]);
        if (! $rental->problems()->where('status', 'open')->exists()) {
            Problem::create([
                'rental_id' => $rental->id,
                'description' => 'Masa rental telah berakhir tetapi item belum dikembalikan.',
                'status' => 'open',
            ]);
        }
    }

    $this->info($rentals->count().' rental ditandai terlambat.');
})->purpose('Mark overdue rentals and create follow-up problems');

Schedule::command('rentals:mark-overdue')->dailyAt('00:10');
