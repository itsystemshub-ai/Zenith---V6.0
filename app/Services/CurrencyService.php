<?php

namespace App\Services;

use App\Models\ExchangeRate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    /**
     * Fetch the official BCV rate.
     * Uses a reliable API for Venezuela rates (Simulation of BCV scraping).
     */
    public function updateOfficialRate(): ?ExchangeRate
    {
        try {
            // Placeholder: Using pydolarve public API as a reliable source for BCV rates
            $response = Http::get('https://pydolarve.com/api/v1/dollar?page=bcv');

            if ($response->successful()) {
                $data = $response->json();
                $rateValue = $data['monitors']['bcv']['price'] ?? null;

                if ($rateValue) {
                    return ExchangeRate::create([
                        'currency_from' => 'USD',
                        'currency_to' => 'VES',
                        'rate' => $rateValue,
                        'effective_at' => now(),
                        'source' => 'BCV (API)',
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error fetching BCV rate: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Convert USD to VES.
     */
    public function convertToVES(float $amountUSD): float
    {
        $rate = ExchangeRate::latestRate();
        return $amountUSD * (float)$rate;
    }

    /**
     * Convert VES to USD.
     */
    public function convertToUSD(float $amountVES): float
    {
        $rate = ExchangeRate::latestRate();
        return $rate > 0 ? $amountVES / (float)$rate : 0;
    }
}
