@extends('layouts.app')

@section('title', 'Daftar Ruangan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-8">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="relative mb-4 sm:mb-0 sm:flex-1 sm:mr-6 animate-slide-down">
                    <div class="relative bg-gradient-to-br from-slate-800/80 to-slate-700/80 backdrop-blur-sm border border-slate-700 rounded-2xl p-6 shadow-2xl">
                        <h1 class="text-4xl font-extrabold mb-2 flex items-center text-white drop-shadow-lg">
                            <i class="fas fa-door-open mr-3 text-blue-400"></i>
                            Daftar Ruangan
                        </h1>
                        <p class="text-slate-300 text-lg font-medium leading-relaxed">
                            Pilih ruangan yang tersedia untuk dipesan
                        </p>
                    </div>
                </div>
                @can('create', App\Models\Room::class)
                    <a href="{{ route('rooms.create') }}" class="inline-flex items-center px-6 py-3 text-lg bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl shadow-lg hover:shadow-2xl transition-all font-semibold transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Ruangan
                    </a>
                @endcan
            </div>
        </div>

        <!-- Rooms Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($rooms as $room)
                <div class="group relative bg-gradient-to-br from-slate-800/80 to-slate-700/80 backdrop-blur-sm rounded-2xl shadow-xl border border-slate-700 overflow-hidden hover:border-blue-500/50 transition-all duration-300 transform hover:scale-105 animate-fade-up dark-card-hover">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/0 via-blue-500/0 to-blue-500/0 group-hover:from-blue-500/10 group-hover:via-blue-500/5 group-hover:to-transparent transition-all duration-300"></div>
                    <div class="p-6 relative z-10">
                        <!-- Room Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-2xl transition-all transform group-hover:rotate-12">
                                    <i class="fas fa-door-open text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white">{{ $room->name }}</h3>
                                    <p class="text-sm text-slate-300 flex items-center mt-1">
                                        <i class="fas fa-users mr-2 text-blue-400"></i>
                                        <span class="font-semibold text-blue-300">{{ $room->capacity }} orang</span>
                                    </p>
                                </div>
                            </div>
                            {{-- Status badge removed per design request --}}
                        </div>

                        <!-- Facilities -->
                        @if($room->facilities)
                            <div class="mb-4 p-3 bg-slate-700/50 rounded-lg border border-slate-600/50">
                                <p class="text-sm text-slate-300 line-clamp-2">
                                    <i class="fas fa-list-ul mr-2 text-cyan-400"></i>
                                    {{ Str::limit($room->facilities, 80) }}
                                </p>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex items-center justify-between gap-2 pt-4 border-t border-slate-700/50 flex-wrap">
                            <a href="{{ route('rooms.show', $room) }}" class="inline-flex items-center px-3 py-2 text-sm font-semibold text-white bg-gradient-to-r from-blue-500 to-cyan-600 hover:from-blue-600 hover:to-cyan-700 rounded-lg shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                <i class="fas fa-eye mr-2"></i>
                                Detail
                            </a>
                            @can('update', $room)
                                <a href="{{ route('rooms.edit', $room) }}" class="inline-flex items-center px-3 py-2 text-sm font-semibold text-white bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 rounded-lg shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit
                                </a>
                            @endcan
                            @can('delete', $room)
                                <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini? Data pemesanan yang terkait akan tetap tersimpan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-2 text-sm font-semibold text-white bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 rounded-lg shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                        <i class="fas fa-trash mr-2"></i>
                                        Hapus
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-gradient-to-br from-slate-800/80 to-slate-700/80 backdrop-blur-sm border border-slate-700 rounded-2xl p-12 text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-slate-600 to-slate-700 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg animate-pulse-glow">
                            <i class="fas fa-door-open text-slate-400 text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Tidak ada ruangan</h3>
                        <p class="text-slate-300 mb-6 text-lg">Belum ada ruangan yang tersedia saat ini.</p>
                        @can('create', App\Models\Room::class)
                            <a href="{{ route('rooms.create') }}" class="inline-flex items-center px-8 py-3 text-lg bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl shadow-lg hover:shadow-2xl transition-all font-semibold transform hover:scale-105">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Ruangan Pertama
                            </a>
                        @endcan
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($rooms->hasPages())
            <div class="mt-8">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
