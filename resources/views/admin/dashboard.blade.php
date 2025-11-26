@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-200 py-8 relative">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header -->
        <div class="mb-8 animate-fade-up">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white flex items-center drop-shadow-lg">
                        <i class="fas fa-chart-line mr-3 text-blue-400"></i>
                        Dashboard
                    </h1>
                    <p class="text-slate-300 text-lg mt-2">Kelola pemesanan ruangan kampus</p>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Ruangan -->
            <div class="group bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-blue-500/50 hover:shadow-2xl transform hover:-translate-y-1 animate-scale-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-300 text-sm font-medium">Total Ruangan</p>
                        <p class="text-3xl font-bold text-white mt-1">{{ $totalRooms }}</p>
                    </div>
                    <div class="w-14 h-14 bg-slate-700/50 rounded-lg flex items-center justify-center transition-transform duration-300 group-hover:rotate-12">
                        <i class="fas fa-door-open text-blue-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Pemesanan -->
            <div class="group bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-green-500/50 hover:shadow-2xl transform hover:-translate-y-1 animate-scale-in animation-delay-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-300 text-sm font-medium">Total Pemesanan</p>
                        <p class="text-3xl font-bold text-white mt-1">{{ $totalBookings }}</p>
                    </div>
                    <div class="w-14 h-14 bg-slate-700/50 rounded-lg flex items-center justify-center transition-transform duration-300 group-hover:rotate-12">
                        <i class="fas fa-calendar-check text-green-400 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Menunggu Persetujuan -->
            <div class="group bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500/50 hover:shadow-2xl transform hover:-translate-y-1 animate-scale-in animation-delay-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-300 text-sm font-medium">Menunggu Persetujuan</p>
                        <p class="text-3xl font-bold text-amber-400 mt-1">{{ $pendingCount }}</p>
                    </div>
                    <div class="w-14 h-14 bg-slate-700/50 rounded-lg flex items-center justify-center transition-transform duration-300 group-hover:rotate-12">
                        <i class="fas fa-hourglass-half text-amber-400 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Pending Bookings -->
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl overflow-hidden animate-fade-up animation-delay-300">
                    <div class="px-6 py-4 bg-slate-800 border-b border-slate-700">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-exclamation-circle text-amber-400 mr-2"></i>
                            Menunggu Persetujuan
                        </h2>
                    </div>
                    <div class="divide-y divide-slate-700 max-h-96 overflow-y-auto">
                        @forelse($pendingBookings as $booking)
                            <div class="p-4 hover:bg-slate-700/50 transition-colors duration-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-white">{{ $booking->room->name }}</h3>
                                        <p class="text-sm text-slate-300 mt-1">{{ $booking->user->name }} - {{ $booking->purpose }}</p>
                                        <div class="flex items-center space-x-3 mt-2 text-xs text-slate-400">
                                            <span><i class="fas fa-calendar"></i> {{ $booking->booking_date->format('d M Y') }}</span>
                                            <span><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}-{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2 ml-2">
                                        <form action="{{ route('admin.approve', $booking) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-2 text-green-400 hover:bg-green-500/10 rounded-lg transition-all" title="Setujui">
                                                <i class="fas fa-check text-lg"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.reject', $booking) }}" method="POST" class="inline" onsubmit="event.preventDefault(); if(confirm('Tolak pemesanan ini?')) { this.submit(); }">
                                            @csrf
                                            <button type="submit" class="p-2 text-red-400 hover:bg-red-500/10 rounded-lg transition-all" title="Tolak">
                                                <i class="fas fa-times text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-slate-500">
                                <i class="fas fa-check-circle text-3xl text-green-400 mb-2"></i>
                                <p class="font-medium">Tidak ada pemesanan pending</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Calendar -->
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl p-6 animate-fade-up animation-delay-400">
                    <h2 class="text-lg font-bold text-white mb-6 flex items-center">
                        <i class="fas fa-calendar text-blue-400 mr-2"></i>
                        Jadwal Ruangan
                    </h2>
                    
                    @php
                        $dates = $calendarDays;
                        $dateColors = [];
                        $colorPalette = [
                            ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-300', 'ring' => 'ring-blue-400/50'],
                            ['bg' => 'bg-purple-500/10', 'text' => 'text-purple-300', 'ring' => 'ring-purple-400/50'],
                            ['bg' => 'bg-pink-500/10', 'text' => 'text-pink-300', 'ring' => 'ring-pink-400/50'],
                            ['bg' => 'bg-indigo-500/10', 'text' => 'text-indigo-300', 'ring' => 'ring-indigo-400/50'],
                            ['bg' => 'bg-cyan-500/10', 'text' => 'text-cyan-300', 'ring' => 'ring-cyan-400/50'],
                            ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-300', 'ring' => 'ring-emerald-400/50'],
                        ];
                        $paletteIndex = 0;
                        foreach($calendarBookings->keys() as $bookingDate) {
                            $dateColors[$bookingDate] = $colorPalette[$paletteIndex % count($colorPalette)];
                            $paletteIndex++;
                        }
                    @endphp

                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-700">
                        <button onclick="previousMonth()" class="p-2 hover:bg-slate-700 rounded-lg transition-all"><i class="fas fa-chevron-left text-slate-400"></i></button>
                        <h3 class="font-bold text-white text-lg">{{ $displayDate->translatedFormat('F Y') }}</h3>
                        <button onclick="nextMonth()" class="p-2 hover:bg-slate-700 rounded-lg transition-all"><i class="fas fa-chevron-right text-slate-400"></i></button>
                    </div>
                    
                    <div class="grid grid-cols-7 gap-1 text-center text-xs">
                        @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                            <div class="text-slate-400 font-semibold py-2">{{ $day }}</div>
                        @endforeach
                        
                        @foreach($dates as $date)
                            @php
                                $dateStr = $date->toDateString();
                                $hasBooking = $calendarBookings->has($dateStr);
                                $isToday = $dateStr === $today;
                                $isCurrentMonth = $date->month === $displayDate->month;
                                $colorMap = $dateColors[$dateStr] ?? null;
                            @endphp
                            <div class="aspect-square flex items-center justify-center rounded-lg text-sm font-semibold transition-all
                                {{ !$isCurrentMonth ? 'text-slate-600' : '' }}
                                {{ $isToday ? 'bg-blue-500 text-white ring-2 ring-blue-400' : '' }}
                                @if($hasBooking && !$isToday)
                                    {{ $colorMap['bg'] }} {{ $colorMap['text'] }} ring-1 {{ $colorMap['ring'] }} cursor-pointer hover:shadow-md
                                @elseif(!$isToday && $isCurrentMonth)
                                    text-slate-200 hover:bg-slate-700/50
                                @endif
                            ">
                                {{ $date->format('d') }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <!-- Ruangan Sedang Dipinjam -->
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl overflow-hidden animate-fade-up animation-delay-400 flex flex-col">
                    <div class="px-6 py-4 bg-slate-800 border-b border-slate-700">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-check-circle text-green-400 mr-2"></i>
                            Sedang Dipinjam
                        </h2>
                    </div>
                    <div class="flex-1 overflow-y-auto p-4 space-y-6">
                        @forelse($roomsWithBookings as $date => $roomsForDate)
                            <div class="mb-4 pb-2 border-b border-slate-700">
                                <h3 class="text-white text-md font-bold mb-2">{{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }}</h3>
                                <div class="space-y-3">
                                    @foreach($roomsForDate as $roomData)
                                        @php
                                            $colorMap = $dateColors[$date] ?? ['bg' => 'bg-green-500/10', 'text' => 'text-green-300', 'ring' => 'border-green-400/50'];
                                        @endphp
                                        <div class="border-l-4 rounded-lg p-3 hover:shadow-lg transition-all {{ $colorMap['bg'] }} {{ $colorMap['ring'] }}">
                                            <h3 class="font-semibold text-sm truncate {{ $colorMap['text'] }}">{{ $roomData['room']->name }}</h3>
                                            <div class="mt-2 space-y-1.5">
                                                @foreach($roomData['bookings'] as $booking)
                                                    @php
                                                        $currentBookingDateStr = $booking->booking_date->toDateString();
                                                        $defaultColorMap = ['bg' => 'bg-slate-700/50', 'text' => 'text-slate-300'];
                                                        $currentBookingColorMap = $dateColors[$currentBookingDateStr] ?? $defaultColorMap;
                                                    @endphp
                                                    <div class="p-2 rounded-lg {{ $currentBookingColorMap['bg'] }}">
                                                        <div class="flex items-center text-xs {{ $currentBookingColorMap['text'] }}">
                                                            <i class="fas fa-user mr-1.5"></i>
                                                            <span class="font-medium">{{ $booking->user->name }}</span>
                                                            <span class="mx-1.5">-</span>
                                                            <i class="fas fa-clock mr-1.5"></i>
                                                            <span>{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-slate-500">
                                <i class="fas fa-check-circle text-3xl text-green-400 mb-2"></i>
                                <p class="font-medium">Tidak ada ruangan sedang dipinjam</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Kadaluarsa -->
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl overflow-hidden animate-fade-up animation-delay-500">
                    <div class="px-6 py-4 bg-slate-800 border-b border-slate-700">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <i class="fas fa-hourglass-end text-rose-400 mr-2"></i>
                            Kadaluarsa
                        </h2>
                    </div>
                    <div class="divide-y divide-slate-700 max-h-72 overflow-y-auto">
                        @forelse($expiredBookings as $booking)
                            <div class="p-4 flex items-start justify-between hover:bg-slate-700/50 transition-colors duration-200">
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-200">{{ $booking->room->name }}</h3>
                                    <p class="text-xs text-slate-400 mt-1">{{ $booking->user->name }}</p>
                                    <p class="text-xs text-slate-500 mt-1"><i class="fas fa-calendar mr-1"></i>{{ $booking->booking_date->format('d M Y') }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-semibold text-rose-400 bg-rose-500/10 rounded-lg">Kadaluarsa</span>
                            </div>
                        @empty
                            <p class="p-4 text-sm text-slate-500 text-center">Belum ada pemesanan kadaluarsa.</p>
                        @endforelse
                    </div>
                </div>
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
@keyframes scaleIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fade-up {
    animation: fadeUp 0.6s ease-out forwards;
    opacity: 0;
}
.animate-scale-in {
    animation: scaleIn 0.5s ease-out forwards;
    opacity: 0;
}
.animation-delay-100 { animation-delay: 100ms; }
.animation-delay-200 { animation-delay: 200ms; }
.animation-delay-300 { animation-delay: 300ms; }
.animation-delay-400 { animation-delay: 400ms; }
.animation-delay-500 { animation-delay: 500ms; }
</style>
@endpush

@push('scripts')
<script>
    function navigateMonth(delta) {
        let month = {{ $month }};
        let year = {{ $year }};
        month += delta;
        if (month < 1) { month = 12; year--; } 
        else if (month > 12) { month = 1; year++; }
        window.location.href = `{{ route("admin.dashboard") }}?month=${month}&year=${year}`;
    }

    function previousMonth() { navigateMonth(-1); }
    function nextMonth() { navigateMonth(1); }
</script>
@endpush