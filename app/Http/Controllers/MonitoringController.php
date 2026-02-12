<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * MonitoringController
 * 
 * Controller untuk menangani halaman dashboard monitoring
 * kualitas air hidroponik. Data sensor (pH, EC, Suhu) diambil
 * secara realtime dari Firebase Realtime Database melalui JavaScript.
 */
class MonitoringController extends Controller
{
    /**
     * Menampilkan halaman dashboard monitoring.
     * 
     * Dashboard menampilkan:
     * - Card monitoring pH, EC, dan Suhu
     * - Grafik Line Chart realtime menggunakan Chart.js
     * - Status kondisi (Normal / Warning / Bahaya)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('dashboard');
    }
}
