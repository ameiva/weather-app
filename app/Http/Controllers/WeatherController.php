<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherController extends Controller
{
    public function index()
    {
        return view('weather');
    }

    public function fetch(Request $request)
    {
        try {
            $city = $request->city;
            $lat  = $request->lat;
            $lon  = $request->lon;

            $apiKey = env('OPENWEATHER_KEY');
            $cityName = "Lokasi Anda"; // default

            // ============================
            // MODE: CARI KOTA
            // ============================
            if ($city) {
                // Pertama coba cari di Indonesia
                $geo = Http::get("https://api.openweathermap.org/geo/1.0/direct", [
                    'q' => $city . ',ID',
                    'limit' => 1,
                    'appid' => $apiKey
                ])->json();

                // fallback: cari tanpa country code
                if (!is_array($geo) || count($geo) == 0) {
                    $geo = Http::get("https://api.openweathermap.org/geo/1.0/direct", [
                        'q' => $city,
                        'limit' => 1,
                        'appid' => $apiKey
                    ])->json();
                }

                if (!is_array($geo) || count($geo) == 0) {
                    return response()->json(['error' => 'Kota tidak ditemukan'], 404);
                }

                $lat = $geo[0]['lat'];
                $lon = $geo[0]['lon'];
                $cityName = $geo[0]['name'];
            }

            // ============================
            // DATA CUACA SAAT INI
            // ============================
            $current = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                'lat' => $lat,
                'lon' => $lon,
                'units' => 'metric',
                'lang' => 'id',
                'appid' => $apiKey
            ])->json();

            $offset = $current['timezone'] ?? 0;

            // ============================
            // FORECAST 5 HARI
            // ============================
            $forecastRaw = Http::get("https://api.openweathermap.org/data/2.5/forecast", [
                'lat' => $lat,
                'lon' => $lon,
                'units' => 'metric',
                'lang' => 'id',
                'appid' => $apiKey
            ])->json();

            $forecast = [];
            $picked = [];

            foreach ($forecastRaw['list'] as $item) {
                $date = substr($item['dt_txt'], 0, 10);

                if (!in_array($date, $picked)) {
                    $picked[] = $date;

                    $hari = date("D", strtotime($date));
                    $hariIndo = [
                        "Mon" => "Sen",
                        "Tue" => "Sel",
                        "Wed" => "Rab",
                        "Thu" => "Kam",
                        "Fri" => "Jum",
                        "Sat" => "Sab",
                        "Sun" => "Min",
                    ];

                    $forecast[] = [
                        'day'  => $hariIndo[$hari] ?? $hari,
                        'temp' => round($item['main']['temp']),
                        'icon' => $item['weather'][0]['icon']
                    ];
                }

                if (count($forecast) >= 5) break;
            }

            // ============================
            // KUALITAS UDARA
            // ============================
            $air = Http::get("https://api.openweathermap.org/data/2.5/air_pollution", [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => $apiKey
            ])->json();

            $aqiIndex = $air['list'][0]['main']['aqi'] ?? 1;
            $aqiText = [
                1 => "Good",
                2 => "Fair",
                3 => "Moderate",
                4 => "Poor",
                5 => "Very Poor"
            ];

            // ============================
            // KONVERSI SUNRISE/SUNSET
            // ============================
            $sunrise = isset($current['sys']['sunrise']) ? gmdate("H:i", $current['sys']['sunrise'] + $offset) : null;
            $sunset  = isset($current['sys']['sunset'])  ? gmdate("H:i", $current['sys']['sunset'] + $offset) : null;

            // ============================
            // RESPONSE
            // ============================
            return response()->json([
                'city'       => $cityName,
                'temp'       => round($current['main']['temp'] ?? 0),
                'feels'      => round($current['main']['feels_like'] ?? 0),
                'humidity'   => $current['main']['humidity'] ?? 0,
                'pressure'   => $current['main']['pressure'] ?? 0,
                'wind'       => $current['wind']['speed'] ?? 0,
                'visibility' => $current['visibility'] ?? 0,
                'description'=> ucfirst($current['weather'][0]['description'] ?? ''),
                'icon'       => $current['weather'][0]['icon'] ?? '01d',
                'sunrise'    => $sunrise,
                'sunset'     => $sunset,
                'aqi' => [
                    'index'  => $aqiIndex,
                    'status' => $aqiText[$aqiIndex] ?? 'Unknown'
                ],
                'forecast' => $forecast
            ]);

        } catch (\Exception $e) {
            Log::error("Weather fetch error: " . $e->getMessage());
            return response()->json([
                'error' => 'Server Error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}