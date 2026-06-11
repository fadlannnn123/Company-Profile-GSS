<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#0f172a] text-gray-200 overflow-x-hidden">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#0a1022] border-r border-white/5 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <div class="p-5 border-b border-white/5">
                <div class="flex items-center space-x-3">
                    <img 
                        src="{{ asset('images/logo-gss.png') }}" 
                        alt="GSS Logo" 
                        class="w-10 h-10 rounded-xl object-contain"
                    >
                    <div>
                        <h1 class="font-bold text-sm text-white">GLOBALINDO</h1>
                        <p class="text-[10px] text-gray-500 uppercase tracking-wider">Admin Panel</p>
                    </div>
                </div>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/10 text-cyan-400 border border-cyan-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5"></i><span>Dashboard</span>
                </a>

                <a href="{{ route('admin.galleries.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.galleries.*') ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/10 text-cyan-400 border border-cyan-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-images w-5"></i><span>Gallery</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.services.*') ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/10 text-cyan-400 border border-cyan-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-concierge-bell w-5"></i><span>Our Services</span>
                </a>
                <a href="{{ route('admin.customer-experiences.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.customer-experiences.*') ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/10 text-cyan-400 border border-cyan-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-handshake w-5"></i><span>Customer Experiences</span>
                </a>
                <a href="{{ route('admin.vision-mission.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.vision-mission.*') ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/10 text-cyan-400 border border-cyan-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-bullseye w-5"></i><span>Vision & Mission</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.settings.*') ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/10 text-cyan-400 border border-cyan-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-gear w-5"></i><span>Settings</span>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.messages.*') ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/10 text-cyan-400 border border-cyan-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-envelope w-5"></i><span>Messages</span>
                </a>
                <div class="pt-4 mt-4 border-t border-white/5">
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm text-gray-400 hover:bg-white/5 hover:text-white transition">
                        <i class="fa-solid fa-eye w-5"></i><span>View Website</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-sm text-red-400 hover:bg-red-500/10 transition">
                            <i class="fa-solid fa-right-from-bracket w-5"></i><span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 lg:ml-64">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 bg-[#0f172a]/80 backdrop-blur-xl border-b border-white/5 px-4 sm:px-6 py-3 sm:py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="sidebar-toggle" class="lg:hidden text-gray-400 hover:text-white">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>
                        <h2 class="text-base sm:text-lg font-semibold text-white truncate">@yield('title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <span class="text-xs sm:text-sm text-gray-400 hidden sm:block">{{ Auth::user()->name }}</span>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="p-3 sm:p-4 md:p-6">

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Sidebar Overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-30 bg-black/50 hidden lg:hidden"></div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        document.getElementById('sidebar-toggle').addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        function confirmDelete(formId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                background: '#1e293b',
                color: '#e2e8f0',
            }).then((result) => {
                if (result.isConfirmed) document.getElementById(formId).submit();
            });
        }

        function confirmDeleteImage(formId, imageName) {
            Swal.fire({
                title: 'Delete ' + imageName + '?',
                text: "This image will be permanently removed from the server.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                background: '#1e293b',
                color: '#e2e8f0',
            }).then((result) => {
                if (result.isConfirmed) document.getElementById(formId).submit();
            });
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#10b981',
                background: '#1e293b',
                color: '#e2e8f0',
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: "{!! implode('<br>', $errors->all()) !!}",
                confirmButtonColor: '#ef4444',
                background: '#1e293b',
                color: '#e2e8f0',
            });
        @endif
    </script>
</body>
</html>
