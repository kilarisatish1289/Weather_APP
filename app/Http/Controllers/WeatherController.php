<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use Illuminate\Support\Facades\Http;
class WeatherController extends Controller
{
    public function index()
    {
        $cities = City::all();
        $weatherData = [];
        foreach ($cities as $city) {
            //$response = Http::get('https://api.open-meteo.com/v1/forecast', [
			$response = Http::get('https://historical-forecast-api.open-meteo.com/v1/forecast', [
                'latitude' => $city->latitude,
                'longitude' => $city->longitude,
				'start_date' => '2025-12-26',
				'end_date' => '2025-12-31',
				'daily'     => 'temperature_2m_max',
				'hourly'     => 'temperature_2m',
				//'timeformat'     => 'unixtime',
				 
				'timezone'  => 'auto',
                'current_weather' => true,
            ]);
			//dump($response->json());
            if ($response->successful()) {
                $weatherData[] = [
                    'city' => $city->city,
                    'weather' => $response->json()['current_weather'],
					'daily_time'=>$response->json()['daily']['time'],
					'daily_max'=>$response->json()['daily']['temperature_2m_max']
                ];
            }
			
        }

        return view('weather.index', compact('weatherData'));
    }
}
