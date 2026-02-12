<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonitoringController;

/*
|--------------------------------------------------------------------------
| Web Routes - Monitoring Kualitas Air Hidroponik
|--------------------------------------------------------------------------
|
| Route utama mengarah ke dashboard monitoring yang menampilkan
| data realtime dari sensor pH, EC, dan Suhu air hidroponik.
|
*/

// Halaman utama - Dashboard Monitoring
Route::get('/', [MonitoringController::class, 'index'])->name('dashboard');
