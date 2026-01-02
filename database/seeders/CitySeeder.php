<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        City::insert([
           [
                'city' => 'London',
					'latitude' => 51.5072,
					'longitude' => 0.1276,
            ],
            [
					'city' => 'Ottawa',
					'latitude' => 45.4201,
					'longitude' => 75.7003,
				],
				[
					'city' => 'Madrid',
					'latitude' => 40.4167,
					'longitude' => 3.7033,
				],
				[
					'city' => 'Chennai',
					'latitude' => 13.0843,
					'longitude' => 80.2705,
				]
        ]);
    }
}
