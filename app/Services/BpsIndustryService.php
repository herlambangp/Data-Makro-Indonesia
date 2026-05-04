<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class BpsIndustryService
{
    protected $url;
    protected $key;

    public function __construct()
    {
        $this->url = config('services.bps_industry.url');
        $this->key = config('services.bps_industry.key');
    }

    /**
     * Get industry data from BPS API.
     *
     * @return array|null
     */
    public function getData(): ?array
    {
        return Cache::remember('bps.industry', now()->addHour(), function () {
            $response = Http::withHeaders([
                'X-API-KEY' => $this->key,
                'Accept'    => 'application/json',
            ])->get($this->url);

            if ($response->successful()) {
                // Adjust the key if BPS uses a different wrapper
                return $response->json('data') ?? $response->json();
            }

            logger()->error('BPS Industry API error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return null;
        });
    }
}
?>
