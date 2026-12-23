<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RustAnalyticsClient
{
    public function populationSummary(): ?array
    {
        $url = rtrim((string) config('services.rust_analytics.url'), '/');
        $token = (string) config('services.rust_analytics.token');

        if ($url === '' || $token === '') {
            return null;
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->connectTimeout(0.75)
                ->timeout((float) config('services.rust_analytics.timeout', 2))
                ->get($url.'/internal/v1/analytics/population');

            if (! $response->successful()) {
                Log::warning('Rust analytics returned a non-success response.', ['status' => $response->status()]);

                return null;
            }

            $data = $response->json();

            return is_array($data) && isset($data['total_residents']) ? $data : null;
        } catch (Throwable $exception) {
            Log::notice('Rust analytics is unavailable; dashboard will use PostgreSQL via Laravel.', [
                'exception' => $exception::class,
            ]);

            return null;
        }
    }
}
