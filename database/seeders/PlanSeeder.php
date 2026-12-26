<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(
            ['slug' => 'standard'],
            [
                'name' => 'Standard',
                'price_monthly' => 3000,
                'currency' => 'XOF',
                'is_active' => true,
            ]
        );
    }
}