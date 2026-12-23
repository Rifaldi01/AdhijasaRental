<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Rental;
use App\Models\Problem;
use App\Support\OperationsNotifier;
use App\Models\IntegrationOutbox;
use Illuminate\Support\Facades\Http;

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
            OperationsNotifier::roles(['superAdmin', 'manager', 'admin'], 'Rental terlambat', 'Rental '.$rental->no_inv.' melewati tanggal pengembalian.', route('problems.index'), 'warning');
        }
    }

    $this->info($rentals->count().' rental ditandai terlambat.');
})->purpose('Mark overdue rentals and create follow-up problems');

Schedule::command('rentals:mark-overdue')->dailyAt('00:10');


Artisan::command('integration:dispatch-outbox', function () {
    $events = IntegrationOutbox::with('partner')
        ->whereIn('status', ['pending', 'failed'])
        ->where(function ($query) {
            $query->whereNull('available_at')->orWhere('available_at', '<=', now());
        })
        ->orderBy('id')->limit(25)->get();

    foreach ($events as $event) {
        $baseUrl = rtrim((string) ($event->partner?->base_url ?: config('services.adhijasa_integration.partner_url')), '/');
        $token = (string) config('services.adhijasa_integration.token');

        if ($baseUrl === '' || $token === '') {
            $event->update(['status' => 'failed', 'attempts' => $event->attempts + 1, 'last_error' => 'Partner URL atau token integrasi belum dikonfigurasi.', 'available_at' => now()->addMinutes(15)]);
            continue;
        }

        try {
            $http = Http::withToken($token)->acceptJson()->timeout(20);
            if ($event->event_type === 'transfer.requested') {
                $response = $http->post($baseUrl.'/api/integration/v1/transfers', $event->payload);
            } else {
                $remoteId = data_get($event->payload, 'external_request_id');
                $response = $http->patch($baseUrl.'/api/integration/v1/transfers/'.$remoteId.'/status', [
                    'status' => data_get($event->payload, 'status'),
                ]);
            }

            if ($response->successful()) {
                $event->update(['status' => 'processed', 'attempts' => $event->attempts + 1, 'processed_at' => now(), 'last_error' => null]);
                continue;
            }

            $attempts = $event->attempts + 1;
            $event->update(['status' => 'failed', 'attempts' => $attempts, 'last_error' => $response->body(), 'available_at' => now()->addMinutes(min(60, 2 ** min($attempts, 6)))]);
        } catch (\Throwable $exception) {
            $attempts = $event->attempts + 1;
            $event->update(['status' => 'failed', 'attempts' => $attempts, 'last_error' => $exception->getMessage(), 'available_at' => now()->addMinutes(min(60, 2 ** min($attempts, 6)))]);
        }
    }

    $this->info($events->count().' event integrasi diproses.');
})->purpose('Dispatch retryable integration outbox events');

Schedule::command('integration:dispatch-outbox')->everyMinute()->withoutOverlapping();
