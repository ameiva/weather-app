<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;
use App\Http\Requests\PostRequest;

Route::get('/weather', [WeatherController::class, 'index'])->name('weather');
Route::get('/weather/fetch', [WeatherController::class, 'fetch'])->name('weather.fetch');

Route::get('/', function () {
    return view('welcome');
});

Route::post('/', function (PostRequest $request) {
    return back()->with('success', 'Data Added Successfully.');
});

Route::post('/send-feedback', function (PostRequest $request) {
    return response()->json([
        'status' => 'ok',
        'message' => 'Feedback received',
        'data' => $request->only(['title','body'])
    ]);
});