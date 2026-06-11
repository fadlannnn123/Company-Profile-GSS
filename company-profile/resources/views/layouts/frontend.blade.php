<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings['meta_title'] ?? 'PT Globalindo Shipping Service' }}</title>
    <meta name="description" content="{{ $settings['meta_description'] ?? '' }}">
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta property="og:title" content="{{ $settings['meta_title'] ?? '' }}">
    <meta property="og:description" content="{{ $settings['meta_description'] ?? '' }}">
    @if(!empty($settings['meta_image']))
    <meta property="og:image" content="{{ asset('storage/' . $settings['meta_image']) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-800">

    {{-- Loading Screen --}}
    <div id="loading-screen" class="fixed inset-0 z-[9999] flex items-center justify-center bg-[#0a1628]">
        <div class="text-center">
            <div class="relative w-20 h-20 mx-auto mb-4">
                <div class="absolute inset-0 border-4 border-cyan-400/30 rounded-full"></div>
                <div class="absolute inset-0 border-4 border-transparent border-t-cyan-400 rounded-full animate-spin"></div>
                <i class="fa-solid fa-anchor absolute inset-0 flex items-center justify-center text-cyan-400 text-2xl"></i>
            </div>
            <p class="text-cyan-300 text-sm tracking-[0.3em] uppercase">{{ __('Loading') }}</p>
        </div>
    </div>

    {{-- Navbar --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 py-4 lg:py-6">
        <div class="max-w-[1500px] mx-auto px-6 sm:px-12 lg:px-20">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="navbar-logo-link flex items-center space-x-3 sm:space-x-4 group">
                    <img 
                        src="{{ !empty($settings['logo']) ? asset('storage/' . $settings['logo']) : asset('images/logo-gss.png') }}" 
                        alt="PT Globalindo Shipping Service" 
                        class="navbar-logo h-11 sm:h-13 md:h-14 w-auto object-contain transition-all duration-300 ease-out group-hover:scale-105 group-hover:brightness-110"
                        style="filter: drop-shadow(0 2px 8px rgba(0,0,0,0.3)); max-height: 56px;"
                    >
                    <span class="text-white font-semibold text-xs sm:text-sm hidden sm:block tracking-wider uppercase" style="text-shadow: 0 1px 4px rgba(0,0,0,0.5); font-family: 'Inter', sans-serif;">PT GLOBALINDO SHIPPING SERVICE</span>
                </a>

                <div class="hidden lg:flex items-center space-x-7">
                    <a href="#about" class="nav-link text-white/90 hover:text-white transition text-sm font-medium tracking-wide">{{ __('About Us') }}</a>
                    <a href="#background" class="nav-link text-white/90 hover:text-white transition text-sm font-medium tracking-wide">{{ __('Background') }}</a>
                    <a href="#vision" class="nav-link text-white/90 hover:text-white transition text-sm font-medium tracking-wide">{{ __('Vision & Mission') }}</a>
                    <a href="#motto" class="nav-link text-white/90 hover:text-white transition text-sm font-medium tracking-wide">{{ __('Motto & Principle') }}</a>
                    <a href="#services" class="nav-link text-white/90 hover:text-white transition text-sm font-medium tracking-wide">{{ __('Our Services') }}</a>
                    <a href="#customers" class="nav-link text-white/90 hover:text-white transition text-sm font-medium tracking-wide">{{ __('Customers') }}</a>
                    <a href="#gallery" class="nav-link text-white/90 hover:text-white transition text-sm font-medium tracking-wide">{{ __('Gallery') }}</a>

                    {{-- Language Switcher --}}
                    <div class="relative ml-2" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-1.5 text-white/90 hover:text-white transition text-sm font-medium tracking-wide">
                            @if(app()->getLocale() == 'id')
                                <img src="https://flagcdn.com/w20/id.png" alt="ID" class="w-4 h-auto">
                                <span>ID</span>
                            @else
                                <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-4 h-auto">
                                <span>EN</span>
                            @endif
                            <i class="fa-solid fa-chevron-down text-[10px] ml-0.5"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-3 w-36 bg-[#0a1628]/95 backdrop-blur-lg rounded-xl shadow-xl border border-white/10 overflow-hidden">
                            <a href="{{ route('lang.switch', 'id') }}" class="flex items-center px-4 py-2.5 text-sm text-white/80 hover:text-white hover:bg-white/10 transition">
                                <img src="https://flagcdn.com/w20/id.png" alt="ID" class="w-4 h-auto mr-2"> Indonesia
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}" class="flex items-center px-4 py-2.5 text-sm text-white/80 hover:text-white hover:bg-white/10 transition">
                                <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-4 h-auto mr-2"> English
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Mobile Menu Button --}}
                <button id="mobile-menu-btn" class="lg:hidden text-white text-2xl drop-shadow-md">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden lg:hidden bg-[#0a1628]/95 backdrop-blur-lg mt-2 mx-4 rounded-xl border border-white/5">
            <div class="px-6 py-4 space-y-2">
                <a href="#about" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('About Us') }}</a>
                <a href="#background" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('Background') }}</a>
                <a href="#vision" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('Vision & Mission') }}</a>
                <a href="#motto" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('Motto & Principle') }}</a>
                <a href="#services" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('Our Services') }}</a>
                <a href="#customers" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('Customers') }}</a>
                <a href="#gallery" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('Gallery') }}</a>
                <a href="#contact" class="block text-white/70 hover:text-white py-2 text-sm mobile-nav">{{ __('Contact') }}</a>
                <div class="flex space-x-3 pt-2 border-t border-white/10">
                    <a href="{{ route('lang.switch', 'id') }}" class="flex items-center px-3 py-1.5 rounded text-xs {{ app()->getLocale()=='id'?'bg-cyan-500 text-white':'text-white/60' }}">
                        <img src="https://flagcdn.com/w20/id.png" alt="ID" class="w-3.5 h-auto mr-1.5"> ID
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}" class="flex items-center px-3 py-1.5 rounded text-xs {{ app()->getLocale()=='en'?'bg-cyan-500 text-white':'text-white/60' }}">
                        <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-3.5 h-auto mr-1.5"> EN
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="bg-[#060d1a] text-white pt-16 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img 
                            src="{{ !empty($settings['logo']) ? asset('storage/' . $settings['logo']) : asset('images/logo-gss.png') }}" 
                            alt="PT Globalindo Shipping Service" 
                            class="h-12 w-auto object-contain"
                            loading="lazy"
                        >
                        <span class="font-bold text-lg">GLOBALINDO</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">{{ $settings['company_tagline_' . app()->getLocale()] ?? '' }}</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-cyan-400">{{ __('Quick Links') }}</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#about" class="hover:text-cyan-400 transition">{{ __('About') }}</a></li>

                        <li><a href="#vision" class="hover:text-cyan-400 transition">{{ __('Vision & Mission') }}</a></li>
                        <li><a href="#gallery" class="hover:text-cyan-400 transition">{{ __('Gallery') }}</a></li>
                        <li><a href="#contact" class="hover:text-cyan-400 transition">{{ __('Contact') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-cyan-400">{{ __('Contact Information') }}</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start space-x-2"><i class="fa-solid fa-location-dot text-cyan-400 mt-1"></i><span>{{ $settings['address'] ?? '' }}</span></li>
                        <li class="flex items-center space-x-2"><i class="fa-solid fa-phone text-cyan-400"></i><span>{{ $settings['phone'] ?? '' }}</span></li>
                        <li class="flex items-center space-x-2"><i class="fa-solid fa-envelope text-cyan-400"></i><span>{{ $settings['email'] ?? '' }}</span></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-cyan-400">{{ __('Company Legality') }}</h4>
                    <p class="text-gray-300 text-xs font-semibold mb-3 uppercase tracking-wider">PT. Globalindo Shipping Service</p>
                    <ul class="space-y-1.5 text-xs text-gray-400">
                        <li class="flex items-start">
                            <span class="text-cyan-500 font-semibold min-w-[85px] shrink-0">SIUPKK</span>
                            <span class="mx-1.5">:</span>
                            <span>AL.310/153/DA-2025</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-cyan-500 font-semibold min-w-[85px] shrink-0">ISAA</span>
                            <span class="mx-1.5">:</span>
                            <span>883/ISAA/II/2026</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-cyan-500 font-semibold min-w-[85px] shrink-0">ISO 9001-2015</span>
                            <span class="mx-1.5">:</span>
                            <span>1504-QMS</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-cyan-500 font-semibold min-w-[85px] shrink-0">NIB/OSS</span>
                            <span class="mx-1.5">:</span>
                            <span>0207250108689</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-cyan-500 font-semibold min-w-[85px] shrink-0">AKTA</span>
                            <span class="mx-1.5">:</span>
                            <span>489 – 30 Juni 2025</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-cyan-500 font-semibold min-w-[85px] shrink-0">NO. AHU</span>
                            <span class="mx-1.5">:</span>
                            <span>0053794.AH.01.01.TAHUN 2025</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-cyan-500 font-semibold min-w-[85px] shrink-0">NPWP</span>
                            <span class="mx-1.5">:</span>
                            <span>1000 0000 03554842</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-6 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ $settings['company_name'] ?? 'PT Globalindo Shipping Service' }}. {{ __('All Rights Reserved') }}.
            </div>
        </div>
    </footer>

    {{-- Back to Top --}}
    <button id="back-to-top" class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full bg-gradient-to-r from-cyan-500 to-blue-600 text-white shadow-lg hidden items-center justify-center hover:scale-110 transition-all">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    {{-- Image Preview Modal --}}
    <div id="image-modal" class="fixed inset-0 z-[9998] hidden items-center justify-center bg-black/80 backdrop-blur-sm">
        <button onclick="closeImageModal()" class="absolute top-6 right-6 text-white text-3xl hover:text-cyan-400 transition">&times;</button>
        <img id="modal-image" src="" alt="" class="max-w-[90vw] max-h-[85vh] rounded-xl shadow-2xl">
    </div>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        AOS.init({ duration: 800, once: true, offset: 100 });

        // Loading Screen
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('loading-screen').style.opacity = '0';
                setTimeout(() => document.getElementById('loading-screen').style.display = 'none', 500);
            }, 800);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 80) {
                nav.classList.add('bg-[#0a1628]/90', 'backdrop-blur-xl', 'shadow-lg', 'py-2');
                nav.classList.remove('py-4', 'lg:py-6');
            } else {
                nav.classList.remove('bg-[#0a1628]/90', 'backdrop-blur-xl', 'shadow-lg', 'py-2');
                nav.classList.add('py-4', 'lg:py-6');
            }
        });

        // Mobile menu
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
        document.querySelectorAll('.mobile-nav').forEach(link => {
            link.addEventListener('click', () => document.getElementById('mobile-menu').classList.add('hidden'));
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        // Back to top
        window.addEventListener('scroll', () => {
            const btn = document.getElementById('back-to-top');
            if (window.scrollY > 500) { btn.classList.remove('hidden'); btn.classList.add('flex'); }
            else { btn.classList.add('hidden'); btn.classList.remove('flex'); }
        });
        document.getElementById('back-to-top').addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        // Image modal
        function openImageModal(src) {
            document.getElementById('modal-image').src = src;
            const modal = document.getElementById('image-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeImageModal() {
            const modal = document.getElementById('image-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.getElementById('image-modal').addEventListener('click', function(e) {
            if (e.target === this) closeImageModal();
        });

        // SweetAlert for flash messages
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Success!', text: '{{ session("success") }}', confirmButtonColor: '#0891b2' });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: "{!! implode('<br>', $errors->all()) !!}",
                confirmButtonColor: '#ef4444'
            });
        @endif

        // Realtime Weather Widget (Open-Meteo - no API key needed)
        function fetchWeather() {
            const lat = -6.1088;
            const lon = 106.8810;

            fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m&timezone=Asia/Jakarta`)
                .then(r => r.json())
                .then(data => {
                    const c = data.current;
                    const wmoIcons = {
                        0: {desc: 'Clear sky', icon: '01d'}, 1: {desc: 'Mainly clear', icon: '02d'},
                        2: {desc: 'Partly cloudy', icon: '03d'}, 3: {desc: 'Overcast', icon: '04d'},
                        45: {desc: 'Foggy', icon: '50d'}, 48: {desc: 'Rime fog', icon: '50d'},
                        51: {desc: 'Light drizzle', icon: '09d'}, 53: {desc: 'Moderate drizzle', icon: '09d'},
                        55: {desc: 'Dense drizzle', icon: '09d'}, 61: {desc: 'Slight rain', icon: '10d'},
                        63: {desc: 'Moderate rain', icon: '10d'}, 65: {desc: 'Heavy rain', icon: '10d'},
                        71: {desc: 'Slight snow', icon: '13d'}, 73: {desc: 'Moderate snow', icon: '13d'},
                        75: {desc: 'Heavy snow', icon: '13d'}, 80: {desc: 'Slight showers', icon: '09d'},
                        81: {desc: 'Moderate showers', icon: '09d'}, 82: {desc: 'Heavy showers', icon: '09d'},
                        95: {desc: 'Thunderstorm', icon: '11d'}, 96: {desc: 'Thunderstorm + hail', icon: '11d'},
                        99: {desc: 'Thunderstorm + heavy hail', icon: '11d'}
                    };
                    const wmo = wmoIcons[c.weather_code] || {desc: 'N/A', icon: '01d'};

                    document.getElementById('weather-temp').textContent = Math.round(c.temperature_2m);
                    document.getElementById('weather-desc').textContent = wmo.desc;
                    document.getElementById('weather-icon').src = `https://openweathermap.org/img/wn/${wmo.icon}@2x.png`;
                    document.getElementById('weather-city').textContent = 'Tanjung Priok, Jakarta';
                    document.getElementById('weather-humidity').textContent = c.relative_humidity_2m;
                    document.getElementById('weather-wind').textContent = (c.wind_speed_10m / 3.6).toFixed(1);
                    document.getElementById('weather-feels').textContent = Math.round(c.apparent_temperature);

                    const now = new Date();
                    document.getElementById('weather-update').textContent = `Last updated: ${now.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})}`;

                    document.getElementById('weather-loading').classList.add('hidden');
                    document.getElementById('weather-error').classList.add('hidden');
                    document.getElementById('weather-data').classList.remove('hidden');
                })
                .catch(() => {
                    document.getElementById('weather-loading').classList.add('hidden');
                    document.getElementById('weather-data').classList.add('hidden');
                    document.getElementById('weather-error').classList.remove('hidden');
                });
        }
        if (document.getElementById('weather-widget')) {
            fetchWeather();
            setInterval(fetchWeather, 600000); // refresh every 10 minutes
        }
    </script>
</body>
</html>
