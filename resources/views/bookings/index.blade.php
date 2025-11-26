<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pemesanan Saya</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom styles for pagination to look good on dark theme */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
        }
        .pagination li a, .pagination li span {
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border-radius: 0.5rem;
            color: #cbd5e1; /* slate-300 */
            background-color: transparent;
            transition: all 0.2s;
            border: 1px solid #475569; /* slate-600 */
        }
        .pagination li.active span {
            background-color: #3b82f6; /* blue-600 */
            color: white;
            border-color: #3b82f6;
        }
        .pagination li a:hover {
            background-color: #334155; /* slate-700 */
            color: white;
        }
        .pagination li.disabled span {
            color: #64748b; /* slate-500 */
            background-color: transparent;
            border-color: #475569; /* slate-600 */
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.6s ease-out forwards;
            opacity: 0;
        }
        .animation-delay-100 { animation-delay: 100ms; }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <div class="min-h-screen text-slate-200">
        
        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        </div>

        <!-- Custom Page Header -->
        <div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8 relative z-10">
            <div class="px-4 sm:px-0">
                <h1 class="text-4xl font-bold text-white flex items-center drop-shadow-lg">
                    <i class="fas fa-calendar-check mr-3 text-blue-400"></i>
                    Pemesanan Saya
                </h1>
                <p class="text-slate-300 text-lg mt-2">Kelola semua pemesanan ruangan Anda.</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="bg-gradient-to-r from-slate-800/80 via-slate-700/80 to-slate-800/80 backdrop-blur-lg shadow-2xl border-y border-slate-700/50 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 group">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center shadow-lg group-hover:shadow-2xl transition-all group-hover:scale-110 animate-float">
                                    <i class="fas fa-calendar-check text-white text-lg"></i>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                                    Booking Ruangan
                                </span>
                            </a>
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
                                            </span>
                                        </div>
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
        <main class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Bookings List -->
                <div class="space-y-4">
                    @forelse($bookings as $index => $booking)
                        <div class="bg-slate-800/50 backdrop-blur-sm rounded-2xl shadow-xl border border-slate-700 hover:border-blue-500/50 transition-all duration-300 transform hover:scale-[1.02] animate-fade-up" style="animation-delay: {{ $index * 100 }}ms;">
                            <div class="px-6 py-5">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                    <div class="flex items-start space-x-4 flex-1">
                                        <!-- Status Icon -->
                                        <div class="flex-shrink-0 pt-1">
                                            @if($booking->status === 'approved')
                                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center border border-green-500/30">
                                                    <i class="fas fa-check-circle text-green-300 text-xl"></i>
                                                </div>
                                            @elseif($booking->status === 'rejected')
                                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500/20 to-rose-500/20 flex items-center justify-center border border-red-500/30">
                                                    <i class="fas fa-times-circle text-red-300 text-xl"></i>
                                                </div>
                                            @else
                                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-yellow-500/20 to-orange-500/20 flex items-center justify-center border border-yellow-500/30 animate-pulse">
                                                    <i class="fas fa-clock text-yellow-300 text-xl"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <!-- Booking Info -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-col sm:flex-row sm:items-center gap-x-3 mb-2">
                                                <h3 class="text-xl font-bold text-white truncate">{{ $booking->room->name }}</h3>
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full w-fit
                                                    @if($booking->status === 'approved') bg-green-500/20 text-green-300
                                                    @elseif($booking->status === 'rejected') bg-red-500/20 text-red-300
                                                    @else bg-yellow-500/20 text-yellow-300
                                                    @endif">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-slate-300 mb-3 flex items-center">
                                                <i class="fas fa-info-circle mr-2 text-indigo-400"></i>
                                                {{ $booking->purpose }}
                                            </p>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <span class="flex items-center text-sm text-slate-300"><i class="fas fa-calendar mr-2 text-blue-400"></i>{{ $booking->booking_date->format('d M Y') }}</span>
                                                <span class="flex items-center text-sm text-slate-300"><i class="fas fa-clock mr-2 text-purple-400"></i>{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Actions -->
                                    <div class="flex items-center space-x-3 self-start sm:self-center">
                                        <a href="{{ route('bookings.show', $booking) }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-blue-500 to-cyan-600 hover:from-blue-600 hover:to-cyan-700 rounded-lg shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                            <i class="fas fa-eye mr-2"></i>
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16 bg-slate-800/50 backdrop-blur-sm rounded-2xl shadow-2xl border border-slate-700 animate-fade-up">
                            <div class="w-24 h-24 bg-slate-700/50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-600">
                                <i class="fas fa-calendar-times text-slate-500 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">Belum ada pemesanan</h3>
                            <p class="text-slate-400 mb-6 text-lg">Anda belum membuat pemesanan ruangan.</p>
                            @can('create', App\Models\Booking::class)
                                <a href="{{ route('bookings.create') }}" class="inline-flex items-center px-8 py-3 text-lg bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl shadow-lg hover:shadow-2xl transition-all font-semibold transform hover:scale-105">
                                    <i class="fas fa-plus mr-2"></i>
                                    Buat Pemesanan Pertama
                                </a>
                            @endcan
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($bookings->hasPages())
                    <div class="mt-8">
                        {{ $bookings->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
