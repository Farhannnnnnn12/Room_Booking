@extends('layouts.app')

@section('title', 'Expired Bookings')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
    <!-- Animated background orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-red-500/10 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-rose-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>

    <div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8 relative z-10">
        <div class="px-4 sm:px-0">
            <div class="mb-6 animate-fade-down">
                <h1 class="text-4xl font-bold bg-gradient-to-r from-red-400 to-rose-400 bg-clip-text text-transparent">Pemesanan Kedaluwarsa</h1>
                <p class="text-slate-300 mt-2">Daftar pemesanan yang sudah lewat waktu peminjaman (disetujui). Tinjau sebelum menghapus.</p>
            </div>

            <div class="mb-4 animate-fade-up" style="animation-delay: 0.2s;">
                <form action="{{ route('admin.bookings.expired.purge') }}" method="POST" onsubmit="return confirm('Hapus semua pemesanan kedaluwarsa yang terlihat?');">
                    @csrf
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white rounded-lg shadow-lg hover:shadow-2xl font-semibold transform hover:scale-105 transition-all">
                        <i class="fas fa-trash mr-2"></i>
                        Hapus Semua Expired
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="ml-3 px-6 py-3 bg-slate-700/50 text-slate-300 rounded-lg hover:bg-slate-600/50 border border-slate-600 inline-flex items-center transition-all transform hover:scale-105">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </form>
            </div>

            <div class="space-y-4">
                @forelse($expired as $b)
                    <div class="bg-gradient-to-br from-slate-800/80 to-slate-700/80 p-4 rounded-lg border border-slate-700 backdrop-blur-sm flex justify-between items-start hover:border-red-500/50 transition-all group">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-rose-600 rounded-full flex items-center justify-center text-white font-semibold group-hover:shadow-lg group-hover:shadow-red-500/50 transition-all">
                                    {{ strtoupper(substr($b->user->name,0,1)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-white">{{ $b->room->name }} — {{ $b->user->name }}</div>
                                    <div class="text-sm text-slate-400">{{ $b->purpose }}</div>
                                </div>
                            </div>
                            <div class="flex gap-3 text-sm text-slate-300 flex-wrap">
                                <div class="px-3 py-1 bg-blue-600/20 rounded border border-blue-500/30">
                                    <i class="fas fa-calendar mr-1 text-blue-400"></i>
                                    {{ $b->booking_date->format('d M Y') }}
                                </div>
                                <div class="px-3 py-1 bg-purple-600/20 rounded border border-purple-500/30">
                                    <i class="fas fa-clock mr-1 text-purple-400"></i>
                                    {{ \Carbon\Carbon::parse($b->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($b->end_time)->format('H:i') }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 ml-4">
                            <form action="{{ route('admin.bookings.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus pemesanan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                    <i class="fas fa-trash mr-1"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-slate-700/50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-600">
                            <i class="fas fa-check-circle text-green-400 text-3xl"></i>
                        </div>
                        <p class="text-slate-300 text-lg">Tidak ada pemesanan kedaluwarsa.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $expired->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
