<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExchangeRate;
use Carbon\Carbon;

class ExchangeRateSeeder extends Seeder
{
    public function run(): void
    {
        ExchangeRate::create([
            'currency_from' => 'USD',
            'currency_to' => 'VES',
            'rate' => 36.60,
            'effective_at' => Carbon::now(),
            'source' => 'BCV',
        ]);

        $this->command->info('Tasa de cambio BCV (36.60) creada exitosamente.');
    }
}
