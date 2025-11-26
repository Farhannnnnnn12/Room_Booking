@extends('layouts.app')

@section('title', 'Detail Ruangan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-200 py-8 relative">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/2 right-1/2 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8 relative z-10">
        <!-- Back Button & Header -->
        <div class="mb-6 px-4 sm:px-0">
            <a href="{{ route('rooms.index') }}" class="inline-flex items-center text-slate-300 hover:text-blue-400 transition-colors mb-4 group">
                <i class="fas fa-arrow-left mr-2 transition-transform group-hover:-translate-x-1"></i>
                Kembali ke Daftar Ruangan
            </a>
        </div>

        <!-- Room Info Card -->
        <div class="bg-slate-800/50 backdrop-blur-sm rounded-2xl shadow-2xl border border-slate-700 overflow-hidden mb-8 animate-fade-up">
            <div class="px-6 py-5 bg-gradient-to-r from-indigo-600/50 via-purple-600/50 to-pink-600/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-slate-700/50 backdrop-blur rounded-xl flex items-center justify-center border border-slate-600">
                            <i class="fas fa-door-open text-white text-3xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white">{{ $room->name }}</h1>
                            <p class="text-indigo-200 mt-1">Detail informasi ruangan</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        @can('update', $room)
                            <a href="{{ route('rooms.edit', $room) }}" class="inline-flex items-center px-4 py-2 bg-slate-700/50 text-white rounded-lg hover:bg-slate-600/50 transition-colors">
                                <i class="fas fa-edit mr-2"></i>
                                Edit
                            </a>
                        @endcan
                        @can('create', App\Models\Booking::class)
                            <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="inline-flex items-center px-4 py-2 bg-white text-indigo-600 rounded-lg hover:bg-indigo-100 font-semibold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                <i class="fas fa-calendar-plus mr-2"></i>
                                Pesan Ruangan
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Capacity -->
                    <div class="bg-slate-700/50 border border-slate-600 p-5 rounded-xl">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-300">Kapasitas</p>
                                <p class="text-2xl font-bold text-white">{{ $room->capacity }} orang</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Facilities -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-white mb-3 flex items-center">
                        <i class="fas fa-list-ul mr-2 text-indigo-400"></i>
                        Fasilitas
                    </h3>
                    <div class="bg-slate-800 p-4 rounded-lg border border-slate-700">
                        <p class="text-slate-300">{{ $room->facilities ?? 'Tidak ada informasi fasilitas' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings List -->
        <div class="bg-slate-800/50 backdrop-blur-sm rounded-2xl shadow-2xl border border-slate-700 overflow-hidden animate-fade-up animation-delay-200">
            <div class="px-6 py-5 bg-slate-800 border-b border-slate-700">
                <h3 class="text-xl font-semibold text-white flex items-center">
                    <i class="fas fa-calendar-alt mr-3 text-indigo-400"></i>
                    Jadwal Pemesanan
                </h3>
                <p class="mt-1 text-sm text-slate-400">Daftar pemesanan yang sudah disetujui untuk ruangan ini.</p>
            </div>
            <div class="p-6 space-y-4">
                @forelse($bookings as $booking)
                    <div class="p-4 bg-slate-700/50 rounded-xl border border-slate-600 hover:border-blue-500/50 hover:shadow-lg transition-all">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                            <div class="flex-1 mb-3 sm:mb-0">
                                <div class="flex items-center space-x-3 mb-2">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white font-semibold text-sm shadow-lg">
                                        {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white">{{ $booking->user->name }}</p>
                                        <p class="text-sm text-slate-300">{{ $booking->purpose }}</p>
                                    </div>
                                </div>
                                <div class="pl-13 flex flex-col sm:flex-row sm:items-center sm:space-x-4 text-sm text-slate-300">
                                    <span class="flex items-center mb-1 sm:mb-0">
                                        <i class="fas fa-calendar mr-2 text-indigo-400"></i>
                                        {{ $booking->booking_date->format('d M Y') }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-clock mr-2 text-indigo-400"></i>
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - 
                                        {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-500/20 text-green-300 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i>
                                Disetujui
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-slate-700/50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-600">
                            <i class="fas fa-calendar-times text-slate-500 text-3xl"></i>
                        </div>
                        <p class="text-slate-400">Tidak ada pemesanan yang disetujui untuk ruangan ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-up {
    animation: fadeUp 0.6s ease-out forwards;
    opacity: 0;
}
.animation-delay-200 { animation-delay: 200ms; }
</style>
@endpush