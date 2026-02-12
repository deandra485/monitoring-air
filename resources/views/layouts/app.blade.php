{{-- 
    Layout Utama - Monitoring Kualitas Air Hidroponik
    
    Layout ini digunakan sebagai template dasar untuk semua halaman.
    Termasuk: Navbar, Footer, dan integrasi Vite (Tailwind CSS + JS)
--}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Monitoring Kualitas Air Hidroponik - Pemantauan realtime pH, EC, dan Suhu menggunakan sensor IoT dan Firebase.">
    <meta name="keywords" content="hidroponik, monitoring, kualitas air, pH, EC, suhu, IoT, sensor">
    <meta name="author" content="HydroMonitor">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'HydroMonitor - Monitoring Kualitas Air Hidroponik')</title>

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💧</text></svg>">
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Vite Assets (Tailwind CSS + JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-slate-950 text-white font-sans min-h-screen flex flex-col antialiased">

    {{-- ========================================
         NAVBAR
         ======================================== --}}
    <nav class="fixed top-0 left-0 right-0 z-50 glass border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/20 group-hover:shadow-cyan-500/40 transition-shadow duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-lg tracking-tight">
                        <span class="text-white">Hydro</span><span class="text-cyan-400">Monitor</span>
                    </span>
                </a>
                
                {{-- Nav Links (Desktop) --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="#dashboard" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                        Dashboard
                    </a>
                    <a href="#charts" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                        Grafik
                    </a>
                    <a href="#tentang" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                        Tentang
                    </a>
                </div>

                {{-- Right Side - Live Status + Mobile Menu --}}
                <div class="flex items-center gap-4">
                    {{-- Live Indicator --}}
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-medium text-emerald-400">Live</span>
                    </div>

                    {{-- Mobile Menu Button --}}
                    <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-colors" aria-label="Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu Dropdown --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/5">
            <div class="px-4 py-3 space-y-1">
                <a href="#dashboard" class="block px-4 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Dashboard</a>
                <a href="#charts" class="block px-4 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Grafik</a>
                <a href="#tentang" class="block px-4 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Tentang</a>
            </div>
        </div>
    </nav>

    {{-- ========================================
         MAIN CONTENT
         ======================================== --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ========================================
         FOOTER
         ======================================== --}}
    <footer class="border-t border-white/5 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                {{-- Logo Footer --}}
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-slate-400">HydroMonitor</span>
                </div>

                {{-- Copyright --}}
                <p class="text-sm text-slate-500">
                    &copy; {{ date('Y') }} HydroMonitor. Sistem Monitoring Kualitas Air Hidroponik.
                </p>

                {{-- Tech Stack --}}
                <div class="flex items-center gap-3 text-xs text-slate-600">
                    <span>Laravel</span>
                    <span>•</span>
                    <span>Firebase</span>
                    <span>•</span>
                    <span>Chart.js</span>
                    <span>•</span>
                    <span>Tailwind CSS</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile Menu Toggle Script --}}
    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
