<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistem Booking Ruangan Kampus')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-gradient-to-r from-slate-800/80 via-slate-700/80 to-slate-800/80 backdrop-blur-lg shadow-2xl border-b border-slate-700/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        @hasSection('nav-title')
                            @yield('nav-title')
                        @else
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 group">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center shadow-lg group-hover:shadow-2xl transition-all group-hover:scale-110 animate-float">
                                    <i class="fas fa-calendar-check text-white text-lg"></i>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                                    Booking Ruangan
                                </span>
                            </a>
                        @endif
                    </div>
                    <div class="hidden sm:ml-8 sm:flex sm:space-x-1">
                        <a href="{{ route('rooms.index') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-700/50 hover:text-blue-400 transition-all {{ request()->routeIs('rooms.*') ? 'bg-slate-700/50 text-blue-400' : '' }}">
                            <i class="fas fa-door-open mr-2"></i>
                            Ruangan
                        </a>
                        @auth
                            @can('create', App\Models\Booking::class)
                                <a href="{{ route('bookings.create') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-white bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 shadow-md hover:shadow-xl transition-all transform hover:scale-105 btn-primary">
                                    <i class="fas fa-plus mr-2"></i>
                                    Buat Pemesanan
                                </a>
                            @endcan
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-700/50 hover:text-purple-400 transition-all {{ request()->routeIs('admin.*') ? 'bg-slate-700/50 text-purple-400' : '' }}">
                                    <i class="fas fa-chart-line mr-2"></i>
                                    Admin Dashboard
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    @auth
                        <div class="ml-3 relative">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center space-x-3 bg-gradient-to-r from-slate-700/50 to-slate-600/50 px-4 py-2 rounded-lg shadow-lg border border-slate-600/50 hover:border-blue-500/30 transition-all">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white font-semibold text-sm shadow-lg">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-slate-200">{{ auth()->user()->name }}</span>
                                                                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold 
                                                                                    @if(auth()->user()->isAdmin()) bg-purple-500/30 text-purple-300
                                                                                    @elseif(auth()->user()->isLecturer()) bg-blue-500/30 text-blue-300
                                                                                    @else bg-green-500/30 text-green-300
                                                                                    @endif">
                                                                                    @php
                                                                                        $role = auth()->user()->role;
                                                                                        echo e(match ($role) {
                                                                                            'admin' => 'Admin',
                                                                                            'lecturer' => 'Dosen',
                                                                                            'student' => 'Mahasiswa',
                                                                                            default => ucfirst($role),
                                                                                        });
                                                                                    @endphp
                                                                                </span>                                    </div>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-400 hover:bg-red-500/20 hover:text-red-300 rounded-lg transition-all transform hover:scale-105">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 rounded-lg shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk
                        </a>
                    @endauth
                </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="pt-20 pb-12">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                    <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-lg shadow-md animate-slide-down">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg shadow-md animate-slide-down">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg shadow-md animate-slide-down">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800 mb-2">Terjadi kesalahan:</h3>
                                <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    
    @stack('scripts')
</body>
</html>
