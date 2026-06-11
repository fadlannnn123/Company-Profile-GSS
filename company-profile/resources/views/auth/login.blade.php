<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Globalindo Shipping</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#0a1628] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-cyan-500/30">
                <i class="fa-solid fa-ship text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">GLOBALINDO</h1>
            <p class="text-gray-400 text-sm mt-1">Admin Panel Login</p>
        </div>

        <div class="bg-[#1e293b]/50 backdrop-blur-xl rounded-2xl border border-white/10 p-8 shadow-2xl">
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-envelope text-gray-500"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full pl-11 pr-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none placeholder-gray-500"
                                placeholder="admin@globalindo.com">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-500"></i>
                            </div>
                            <input type="password" name="password" required
                                class="w-full pl-11 pr-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none placeholder-gray-500"
                                placeholder="••••••••">
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded bg-[#0f172a] border-white/20 text-cyan-500 focus:ring-cyan-500">
                            <span class="text-gray-400 text-sm">Remember me</span>
                        </label>
                    </div>
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl font-semibold shadow-lg shadow-cyan-500/30 hover:shadow-cyan-500/50 hover:scale-[1.02] transition-all">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i>Sign In
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center text-gray-600 text-xs mt-6">&copy; {{ date('Y') }} PT Globalindo Shipping Service</p>
    </div>
</body>
</html>
