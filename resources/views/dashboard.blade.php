{{-- 
    Dashboard Monitoring Kualitas Air Hidroponik
    
    Halaman utama yang menampilkan:
    - Card monitoring realtime (pH, EC, Suhu)
    - Grafik Line Chart menggunakan Chart.js
    - Integrasi Firebase Realtime Database
    - Status otomatis (Normal / Warning / Bahaya)
    
    Data diambil dari Firebase dan diupdate setiap 5 detik.
    Mode demo tersedia untuk testing tanpa Firebase.
--}}

@extends('layouts.app')

@section('title', 'Dashboard - Monitoring Kualitas Air Hidroponik')

@section('content')
<div class="pt-20 pb-16">

    {{-- ========================================
         HERO SECTION
         ======================================== --}}
    <section id="dashboard" class="relative overflow-hidden">
        {{-- Background Gradient Decoration --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl animate-float" style="animation-delay: -3s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-500/5 rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            {{-- Header --}}
            <div class="text-center mb-12 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 text-sm font-medium mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Realtime Monitoring System
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">
                    <span class="text-white">Monitoring </span>
                    <span class="bg-gradient-to-r from-cyan-400 via-blue-400 to-indigo-400 bg-clip-text text-transparent">Kualitas Air</span>
                    <br class="hidden sm:block">
                    <span class="text-white">Hidroponik</span>
                </h1>
                <p class="text-slate-400 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
                    Pemantauan realtime parameter pH, EC, dan Suhu air untuk memastikan 
                    pertumbuhan tanaman hidroponik yang optimal.
                </p>
            </div>

            {{-- Last Update Info --}}
            <div class="flex justify-center mb-10 animate-fade-in-up-delay-1">
                <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-2xl glass-light">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm text-slate-400">Update terakhir:</span>
                    <span id="last-update" class="text-sm font-semibold text-white">Menunggu data...</span>
                </div>
            </div>

            {{-- ========================================
                 MONITORING CARDS
                 ======================================== --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16 animate-fade-in-up-delay-2">

                {{-- Card pH --}}
                <div id="card-ph" class="group relative overflow-hidden rounded-2xl glass border border-white/10 p-6 transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1">
                    {{-- Card Glow Effect --}}
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-gradient-to-br from-indigo-500/5 to-purple-500/5"></div>
                    
                    <div class="relative">
                        {{-- Header --}}
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/20 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white text-base">pH Air</h3>
                                    <p class="text-xs text-slate-500">Tingkat Keasaman</p>
                                </div>
                            </div>
                            {{-- Status Badge --}}
                            <span id="status-ph" class="px-3 py-1 rounded-full text-xs font-semibold badge-normal transition-all duration-300">
                                Menunggu...
                            </span>
                        </div>

                        {{-- Value Display --}}
                        <div class="mb-4">
                            <div class="flex items-baseline gap-1">
                                <span id="value-ph" class="text-5xl font-extrabold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent transition-all duration-300">
                                    --
                                </span>
                                <span class="text-lg text-slate-500 font-medium">pH</span>
                            </div>
                        </div>

                        {{-- Progress Bar (visual range indicator) --}}
                        <div class="mb-3">
                            <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div id="bar-ph" class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full transition-all duration-700 ease-out" style="width: 0%"></div>
                            </div>
                        </div>

                        {{-- Range Info --}}
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Normal: 5.5 - 6.5</span>
                            </div>
                            <span id="status-icon-ph" class="text-emerald-400">●</span>
                        </div>
                    </div>
                </div>

                {{-- Card EC --}}
                <div id="card-ec" class="group relative overflow-hidden rounded-2xl glass border border-white/10 p-6 transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-gradient-to-br from-cyan-500/5 to-teal-500/5"></div>
                    
                    <div class="relative">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500/20 to-teal-500/20 border border-cyan-500/20 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white text-base">EC</h3>
                                    <p class="text-xs text-slate-500">Electrical Conductivity</p>
                                </div>
                            </div>
                            <span id="status-ec" class="px-3 py-1 rounded-full text-xs font-semibold badge-normal transition-all duration-300">
                                Menunggu...
                            </span>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-baseline gap-1">
                                <span id="value-ec" class="text-5xl font-extrabold bg-gradient-to-r from-cyan-400 to-teal-400 bg-clip-text text-transparent transition-all duration-300">
                                    --
                                </span>
                                <span class="text-lg text-slate-500 font-medium">mS/cm</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div id="bar-ec" class="h-full bg-gradient-to-r from-cyan-500 to-teal-500 rounded-full transition-all duration-700 ease-out" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Normal: 1.2 - 2.0 mS/cm</span>
                            </div>
                            <span id="status-icon-ec" class="text-emerald-400">●</span>
                        </div>
                    </div>
                </div>

                {{-- Card Suhu --}}
                <div id="card-suhu" class="group relative overflow-hidden rounded-2xl glass border border-white/10 p-6 transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-gradient-to-br from-orange-500/5 to-amber-500/5"></div>
                    
                    <div class="relative">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/20 border border-orange-500/20 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M3 12a9 9 0 0118 0 9 9 0 01-18 0zm9-7v2m0 10v2m7-7h-2M6 12H4"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white text-base">Suhu Air</h3>
                                    <p class="text-xs text-slate-500">Temperature</p>
                                </div>
                            </div>
                            <span id="status-suhu" class="px-3 py-1 rounded-full text-xs font-semibold badge-normal transition-all duration-300">
                                Menunggu...
                            </span>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-baseline gap-1">
                                <span id="value-suhu" class="text-5xl font-extrabold bg-gradient-to-r from-orange-400 to-amber-400 bg-clip-text text-transparent transition-all duration-300">
                                    --
                                </span>
                                <span class="text-lg text-slate-500 font-medium">°C</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div id="bar-suhu" class="h-full bg-gradient-to-r from-orange-500 to-amber-500 rounded-full transition-all duration-700 ease-out" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Normal: 20 - 28 °C</span>
                            </div>
                            <span id="status-icon-suhu" class="text-emerald-400">●</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ========================================
                 CHARTS SECTION
                 ======================================== --}}
            <section id="charts" class="space-y-6 animate-fade-in-up-delay-3">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-white mb-2">Grafik Realtime</h2>
                    <p class="text-slate-400 text-sm">Menampilkan 20 data terakhir • Auto update setiap 5 detik</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Chart pH --}}
                    <div class="rounded-2xl glass border border-white/10 p-5 transition-all duration-300 hover:border-indigo-500/20">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-3 h-3 rounded-full bg-indigo-500"></div>
                            <h3 class="font-semibold text-white text-sm">Grafik pH Air</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="chart-ph"></canvas>
                        </div>
                    </div>

                    {{-- Chart EC --}}
                    <div class="rounded-2xl glass border border-white/10 p-5 transition-all duration-300 hover:border-cyan-500/20">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-3 h-3 rounded-full bg-cyan-500"></div>
                            <h3 class="font-semibold text-white text-sm">Grafik EC</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="chart-ec"></canvas>
                        </div>
                    </div>

                    {{-- Chart Suhu --}}
                    <div class="rounded-2xl glass border border-white/10 p-5 transition-all duration-300 hover:border-orange-500/20">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                            <h3 class="font-semibold text-white text-sm">Grafik Suhu Air</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="chart-suhu"></canvas>
                        </div>
                    </div>

                </div>
            </section>

            {{-- ========================================
                 TENTANG SECTION
                 ======================================== --}}
            <section id="tentang" class="mt-16">
                <div class="rounded-2xl glass border border-white/10 p-8">
                    <h2 class="text-xl font-bold text-white mb-4">Tentang Sistem</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-slate-400">
                        <div>
                            <h4 class="font-semibold text-white mb-2">📡 Data Sensor</h4>
                            <p>Data dibaca dari sensor pH, EC, dan Suhu yang terhubung ke mikrokontroler dan dikirim ke Firebase Realtime Database.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-white mb-2">⚡ Realtime Update</h4>
                            <p>Dashboard diperbarui secara otomatis setiap 5 detik. Status kondisi air dihitung berdasarkan range optimal untuk hidroponik.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-white mb-2">📊 Visualisasi</h4>
                            <p>Grafik line chart menampilkan tren 20 data terakhir untuk membantu menganalisis pola perubahan kualitas air.</p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </section>

</div>
@endsection

@push('scripts')
{{-- ========================================
     FIREBASE SDK (via CDN)
     ======================================== --}}
<script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.7.1/firebase-database-compat.js"></script>

{{-- ========================================
     CHART.JS (via CDN)
     ======================================== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
// ============================================================
// KONFIGURASI
// ============================================================

/**
 * DEMO_MODE = true  → Menggunakan data simulasi (tidak perlu Firebase)
 * DEMO_MODE = false → Mengambil data dari Firebase Realtime Database
 * 
 * Untuk menggunakan Firebase:
 * 1. Set DEMO_MODE = false
 * 2. Isi firebaseConfig dengan konfigurasi project Firebase Anda
 * 3. Pastikan struktur Firebase sesuai: monitoring/{key}/{ ph, ec, suhu, timestamp }
 */
const DEMO_MODE = true;

// Konfigurasi Firebase — ganti dengan konfigurasi project Anda
const firebaseConfig = {
    apiKey: "YOUR_API_KEY",
    authDomain: "YOUR_PROJECT.firebaseapp.com",
    databaseURL: "https://YOUR_PROJECT-default-rtdb.firebaseio.com",
    projectId: "YOUR_PROJECT",
    storageBucket: "YOUR_PROJECT.appspot.com",
    messagingSenderId: "YOUR_SENDER_ID",
    appId: "YOUR_APP_ID"
};

// Interval auto-refresh (dalam milidetik)
const REFRESH_INTERVAL = 5000; // 5 detik

// Jumlah data maksimum yang ditampilkan di chart
const MAX_DATA_POINTS = 20;

// ============================================================
// RANGE PARAMETER - Batas Normal, Warning, dan Bahaya
// ============================================================
const RANGES = {
    ph: {
        normal: { min: 5.5, max: 6.5 },
        warning: { min: 5.0, max: 7.0 },
        // Di luar warning = Bahaya
        unit: 'pH',
        barMax: 14 // Skala pH 0-14
    },
    ec: {
        normal: { min: 1.2, max: 2.0 },
        warning: { min: 0.8, max: 2.5 },
        unit: 'mS/cm',
        barMax: 4 // Skala bar progress
    },
    suhu: {
        normal: { min: 20, max: 28 },
        warning: { min: 18, max: 30 },
        unit: '°C',
        barMax: 45 // Skala suhu
    }
};

// ============================================================
// ELEMEN DOM
// ============================================================
const elements = {
    ph:   { value: document.getElementById('value-ph'),   status: document.getElementById('status-ph'),   bar: document.getElementById('bar-ph'),   card: document.getElementById('card-ph'),   icon: document.getElementById('status-icon-ph')   },
    ec:   { value: document.getElementById('value-ec'),   status: document.getElementById('status-ec'),   bar: document.getElementById('bar-ec'),   card: document.getElementById('card-ec'),   icon: document.getElementById('status-icon-ec')   },
    suhu: { value: document.getElementById('value-suhu'), status: document.getElementById('status-suhu'), bar: document.getElementById('bar-suhu'), card: document.getElementById('card-suhu'), icon: document.getElementById('status-icon-suhu') }
};

const lastUpdateEl = document.getElementById('last-update');

// ============================================================
// FUNGSI: Menentukan Status (Normal / Warning / Bahaya)
// ============================================================

/**
 * Menghitung status berdasarkan nilai dan tipe parameter
 * @param {string} type - 'ph', 'ec', atau 'suhu'
 * @param {number} value - Nilai sensor
 * @returns {Object} { status, badgeClass, color, iconColor }
 */
function getStatus(type, value) {
    const range = RANGES[type];
    
    // Cek apakah dalam range Normal
    if (value >= range.normal.min && value <= range.normal.max) {
        return {
            status: 'Normal',
            badgeClass: 'badge-normal',
            cardClass: 'card-status-normal',
            iconColor: 'text-emerald-400'
        };
    }
    
    // Cek apakah dalam range Warning
    if (value >= range.warning.min && value <= range.warning.max) {
        return {
            status: 'Warning',
            badgeClass: 'badge-warning',
            cardClass: 'card-status-warning',
            iconColor: 'text-amber-400'
        };
    }
    
    // Di luar semua range = Bahaya
    return {
        status: 'Bahaya',
        badgeClass: 'badge-danger',
        cardClass: 'card-status-danger',
        iconColor: 'text-red-400'
    };
}

// ============================================================
// FUNGSI: Update Card UI
// ============================================================

/**
 * Memperbarui tampilan card monitoring
 * @param {string} type - 'ph', 'ec', atau 'suhu'
 * @param {number} value - Nilai sensor terbaru
 */
function updateCard(type, value) {
    const el = elements[type];
    const status = getStatus(type, value);
    const range = RANGES[type];
    
    // Update nilai dengan animasi
    el.value.textContent = value.toFixed(1);
    el.value.classList.add('animate-value-update');
    setTimeout(() => el.value.classList.remove('animate-value-update'), 400);
    
    // Update status badge
    el.status.textContent = status.status;
    el.status.className = `px-3 py-1 rounded-full text-xs font-semibold transition-all duration-300 ${status.badgeClass}`;
    
    // Update card border glow
    el.card.classList.remove('card-status-normal', 'card-status-warning', 'card-status-danger');
    el.card.classList.add(status.cardClass);
    
    // Update status icon color
    el.icon.className = status.iconColor;
    
    // Update progress bar (berdasarkan skala)
    const percentage = Math.min(100, Math.max(0, (value / range.barMax) * 100));
    el.bar.style.width = percentage + '%';
}

// ============================================================
// INISIALISASI CHART.JS
// ============================================================

/**
 * Membuat konfigurasi Chart.js dengan tema dark
 * @param {string} canvasId - ID elemen canvas
 * @param {string} label - Label dataset
 * @param {string} borderColor - Warna garis
 * @param {string} gradientStart - Warna awal gradient (fill)
 * @returns {Chart} Instance Chart.js
 */
function createChart(canvasId, label, borderColor, gradientStart) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext('2d');
    
    // Buat gradient fill untuk area di bawah garis
    const gradient = ctx.createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight);
    gradient.addColorStop(0, gradientStart + '30'); // 19% opacity
    gradient.addColorStop(0.5, gradientStart + '10'); // 6% opacity
    gradient.addColorStop(1, gradientStart + '00'); // transparent
    
    return new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: label,
                data: [],
                borderColor: borderColor,
                backgroundColor: gradient,
                tension: 0.4,       // Smooth curve
                fill: true,         // Area fill
                pointBackgroundColor: borderColor,
                pointBorderColor: '#0f172a',
                pointBorderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 6,
                pointHoverBorderWidth: 2,
                pointHoverBorderColor: '#fff',
                borderWidth: 2.5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: false // Sembunyikan legend, sudah ada di header
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#e2e8f0',
                    bodyColor: '#e2e8f0',
                    borderColor: borderColor,
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                    titleFont: { family: 'Inter', size: 11 },
                    bodyFont: { family: 'Inter', size: 13, weight: 'bold' },
                    callbacks: {
                        title: function(context) {
                            return '🕐 ' + context[0].label;
                        },
                        label: function(context) {
                            return label + ': ' + context.parsed.y.toFixed(1);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(148, 163, 184, 0.06)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#64748b',
                        maxRotation: 45,
                        font: { family: 'Inter', size: 10 },
                        maxTicksLimit: 8
                    },
                    border: { display: false }
                },
                y: {
                    grid: {
                        color: 'rgba(148, 163, 184, 0.06)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#64748b',
                        font: { family: 'Inter', size: 11 },
                        padding: 8
                    },
                    border: { display: false }
                }
            },
            animation: {
                duration: 600,
                easing: 'easeInOutQuart'
            }
        }
    });
}

// Inisialisasi ketiga chart
const chartPH = createChart('chart-ph', 'pH', '#818cf8', '#818cf8');
const chartEC = createChart('chart-ec', 'EC (mS/cm)', '#22d3ee', '#22d3ee');
const chartSuhu = createChart('chart-suhu', 'Suhu (°C)', '#fb923c', '#fb923c');

// ============================================================
// FUNGSI: Update Chart
// ============================================================

/**
 * Menambahkan data baru ke chart dan batasi maksimal data
 * @param {Chart} chart - Instance Chart.js
 * @param {string} label - Label waktu
 * @param {number} value - Nilai data
 */
function updateChart(chart, label, value) {
    chart.data.labels.push(label);
    chart.data.datasets[0].data.push(value);
    
    // Batasi maksimal data points yang ditampilkan
    if (chart.data.labels.length > MAX_DATA_POINTS) {
        chart.data.labels.shift();
        chart.data.datasets[0].data.shift();
    }
    
    chart.update('active');
}

// ============================================================
// FUNGSI: Format Waktu
// ============================================================

/**
 * Format timestamp ke string waktu HH:MM:SS
 * @param {number|Date} timestamp - UNIX timestamp atau Date object
 * @returns {string} Waktu format HH:MM:SS
 */
function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
}

/**
 * Format timestamp ke string lengkap
 * @param {number|Date} timestamp - UNIX timestamp atau Date object
 * @returns {string} Tanggal dan waktu format lengkap
 */
function formatDateTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
}

// ============================================================
// FUNGSI: Update Dashboard (semua card + chart)
// ============================================================

/**
 * Update keseluruhan dashboard dengan data baru
 * @param {Object} data - { ph, ec, suhu, timestamp }
 */
function updateDashboard(data) {
    const { ph, ec, suhu, timestamp } = data;
    
    // Update cards
    updateCard('ph', ph);
    updateCard('ec', ec);
    updateCard('suhu', suhu);
    
    // Update charts
    const timeLabel = formatTime(timestamp || Date.now());
    updateChart(chartPH, timeLabel, ph);
    updateChart(chartEC, timeLabel, ec);
    updateChart(chartSuhu, timeLabel, suhu);
    
    // Update last update time
    lastUpdateEl.textContent = formatDateTime(timestamp || Date.now());
}

// ============================================================
// MODE: DEMO (Data Simulasi)
// ============================================================

/**
 * Generate data sensor simulasi untuk demo
 * Menghasilkan data acak yang realistis dengan sedikit variasi
 * @returns {Object} { ph, ec, suhu, timestamp }
 */
let demoBasePH = 6.0;
let demoBaseEC = 1.6;
let demoBaseSuhu = 24;

function generateDemoData() {
    // Variasi kecil agar grafik terlihat realistis
    demoBasePH += (Math.random() - 0.5) * 0.4;
    demoBaseEC += (Math.random() - 0.5) * 0.2;
    demoBaseSuhu += (Math.random() - 0.5) * 1.5;
    
    // Batasi agar tidak terlalu jauh dari range wajar
    demoBasePH = Math.max(4.5, Math.min(8.0, demoBasePH));
    demoBaseEC = Math.max(0.5, Math.min(3.0, demoBaseEC));
    demoBaseSuhu = Math.max(16, Math.min(35, demoBaseSuhu));
    
    return {
        ph: parseFloat(demoBasePH.toFixed(1)),
        ec: parseFloat(demoBaseEC.toFixed(1)),
        suhu: parseFloat(demoBaseSuhu.toFixed(1)),
        timestamp: Date.now()
    };
}

// ============================================================
// MODE: FIREBASE (Data Real dari Sensor)
// ============================================================

/**
 * Inisialisasi Firebase dan mulai mendengarkan perubahan data.
 * 
 * Struktur Firebase yang diharapkan:
 * monitoring/
 *   ├── -key1/
 *   │   ├── ph: 6.2
 *   │   ├── ec: 1.5
 *   │   ├── suhu: 25.3
 *   │   └── timestamp: 1707667200000
 *   ├── -key2/
 *   │   ├── ph: 6.1
 *   │   ├── ec: 1.4
 *   │   ├── suhu: 24.8
 *   │   └── timestamp: 1707667205000
 *   └── ...
 * 
 * Cara mengirim data dari ESP32/Arduino:
 * - Gunakan Firebase Arduino Library
 * - Push data ke path "monitoring" dengan { ph, ec, suhu, timestamp }
 */
function initFirebase() {
    // Inisialisasi Firebase App
    firebase.initializeApp(firebaseConfig);
    const database = firebase.database();
    
    // Referensi ke path monitoring
    const monitoringRef = database.ref('monitoring');
    
    // ---- Ambil 20 data terakhir untuk mengisi chart awal ----
    monitoringRef
        .orderByChild('timestamp')
        .limitToLast(MAX_DATA_POINTS)
        .once('value', (snapshot) => {
            const entries = [];
            snapshot.forEach((child) => {
                entries.push(child.val());
            });
            
            // Sort berdasarkan timestamp (ascending)
            entries.sort((a, b) => a.timestamp - b.timestamp);
            
            // Tampilkan semua data awal di chart
            entries.forEach((entry) => {
                updateDashboard(entry);
            });
            
            console.log(`[Firebase] Loaded ${entries.length} initial data points`);
        });
    
    // ---- Listen untuk data baru secara realtime ----
    monitoringRef
        .orderByChild('timestamp')
        .limitToLast(1)
        .on('child_added', (snapshot) => {
            const data = snapshot.val();
            // Hanya update jika data lebih baru dari yang terakhir
            updateDashboard(data);
            console.log('[Firebase] New data:', data);
        });
    
    console.log('[Firebase] Listening for realtime updates...');
}

// ============================================================
// INISIALISASI APLIKASI
// ============================================================

if (DEMO_MODE) {
    console.log('[Demo Mode] Menggunakan data simulasi');
    console.log('[Demo Mode] Untuk menggunakan Firebase, set DEMO_MODE = false');
    
    // Generate data awal (5 titik data)
    for (let i = 0; i < 5; i++) {
        setTimeout(() => {
            updateDashboard(generateDemoData());
        }, i * 300);
    }
    
    // Auto-refresh setiap 5 detik dengan data baru
    setInterval(() => {
        updateDashboard(generateDemoData());
    }, REFRESH_INTERVAL);
    
} else {
    // Mode Firebase — ambil data real dari sensor
    initFirebase();
    
    // Tambahan: Refresh fallback via REST API setiap 5 detik
    // (jika listener Firebase terputus)
    setInterval(() => {
        const url = firebaseConfig.databaseURL + '/monitoring.json?orderBy="timestamp"&limitToLast=1';
        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    const key = Object.keys(data)[0];
                    if (key) {
                        updateDashboard(data[key]);
                    }
                }
            })
            .catch(err => console.warn('[Fallback] Error:', err));
    }, REFRESH_INTERVAL);
}
</script>
@endpush
