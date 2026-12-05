<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('demo:prune-stale')->everyFifteenMinutes()->withoutOverlapping();
Schedule::command('workspaces:purge-expired')
    ->everyFifteenMinutes()
    ->withoutOverlapping()
    ->onSuccess(function (): void {
        $url = config('supportflow.workspaces.cleanup_heartbeat_url');
        if (! is_string($url) || blank($url)) {
            return;
        }

        try {
            $response = Http::connectTimeout(2)
                ->timeout(5)
                ->withoutRedirecting()
                ->retry([1_000, 3_000], when: fn (Throwable $exception): bool => $exception instanceof ConnectionException
                    || ($exception instanceof RequestException && $exception->response->serverError()), throw: false)
                ->get($url);
        } catch (ConnectionException) {
            Log::warning('Workspace cleanup heartbeat could not connect to Forge.');

            return;
        }

        if (! $response->successful()) {
            Log::warning('Forge did not accept the workspace cleanup heartbeat.', ['status' => $response->status()]);
        }
    });
Schedule::command('invoices:purge-expired')->everyFifteenMinutes()->withoutOverlapping();
Schedule::command('uploads:purge-temporary --execute')->hourly()->withoutOverlapping();
Schedule::command('uploads:purge-orphans --execute')->daily()->withoutOverlapping();
Schedule::command('ai:purge-content --execute')->daily()->withoutOverlapping();
Schedule::command('logs:prune --execute')->hourly()->withoutOverlapping();
Schedule::command('queue:prune-failed')->daily();
