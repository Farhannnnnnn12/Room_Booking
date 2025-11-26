@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
<div class="max-w-4xl mx-auto py-8 sm:px-6 lg:px-8">
    <div class="px-4 sm:px-0">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('bookings.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Pemesanan Saya
            </a>
        </div>

        <!-- Booking Info Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
            <div class="px-6 py-5 bg-gradient-to-r 
                @if($booking->status === 'approved') from-green-500 via-emerald-500 to-teal-500
                @elseif($booking->status === 'rejected') from-red-500 via-rose-500 to-pink-500
                @else from-yellow-400 via-orange-500 to-red-500
                @endif">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                            @if($booking->status === 'approved')
                                <i class="fas fa-check-circle text-white text-2xl"></i>
                            @elseif($booking->status === 'rejected')
                                <i class="fas fa-times-circle text-white text-2xl"></i>
                            @else
                                <i class="fas fa-clock text-white text-2xl"></i>
                            @endif
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white">Detail Pemesanan</h1>
                            <p class="text-white/80 mt-1">Informasi lengkap pemesanan ruangan</p>
                        </div>
                    </div>
                    <span class="px-4 py-2 bg-white/20 backdrop-blur text-white rounded-lg font-semibold">
                        @if($booking->status === 'approved') Disetujui
                        @elseif($booking->status === 'rejected') Ditolak
                        @else Menunggu Persetujuan
                        @endif
                    </span>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Room -->
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 p-6 rounded-xl border border-indigo-100">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-door-open text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Ruangan</p>
                                <p class="text-lg font-bold text-gray-900">{{ $booking->room->name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- User -->
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-6 rounded-xl border border-blue-100">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pemesan</p>
                                <p class="text-lg font-bold text-gray-900">{{ $booking->user->name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-xl border border-green-100">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Tanggal</p>
                                <p class="text-lg font-bold text-gray-900">{{ $booking->booking_date->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Time -->
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-6 rounded-xl border border-purple-100">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Waktu</p>
                                <p class="text-lg font-bold text-gray-900">
                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Purpose -->
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-indigo-600"></i>
                        Tujuan Pemesanan
                    </h3>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-gray-700">{{ $booking->purpose }}</p>
                    </div>
                </div>

                <!-- Admin Notes -->
                @if($booking->admin_notes)
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                            Catatan Admin
                        </h3>
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <p class="text-gray-700">{{ $booking->admin_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <!-- Admin Approval Actions (hanya untuk admin dan status pending) -->
                @if(auth()->user()->isAdmin() && $booking->status === 'pending')
                    <div class="mb-4 p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl border-2 border-yellow-200">
                        <h4 class="text-sm font-bold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-gavel mr-2 text-yellow-600"></i>
                            Tindakan Admin
                        </h4>
                        <div class="flex flex-wrap gap-3">
                            <form action="{{ route('admin.approve', $booking) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="admin_notes" value="">
                                <button type="submit" class="inline-flex items-center px-6 py-3 text-sm font-bold text-white bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 hover:from-green-600 hover:to-emerald-700">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Setujui Pemesanan
                                </button>
                            </form>
                            <form action="{{ route('admin.reject', $booking) }}" method="POST" class="inline" onsubmit="event.preventDefault(); if(confirm('Apakah Anda yakin ingin menolak pemesanan ini?')) { this.submit(); }">
                                @csrf
                                <input type="hidden" name="admin_notes" value="">
                                <button type="submit" class="inline-flex items-center px-6 py-3 text-sm font-bold text-white bg-gradient-to-r from-red-500 to-rose-600 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 hover:from-red-600 hover:to-rose-700">
                                    <i class="fas fa-times-circle mr-2"></i>
                                    Tolak Pemesanan
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- User Actions -->
                <div class="flex flex-wrap justify-end gap-3">
                    @can('update', $booking)
                        <a href="{{ route('bookings.edit', $booking) }}" class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-yellow-500 to-orange-500 rounded-lg shadow-md hover:shadow-lg transition-all hover:from-yellow-600 hover:to-orange-600">
                            <i class="fas fa-edit mr-2"></i>
                            Edit
                        </a>
                    @endcan
                    @can('delete', $booking)
                        <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pemesanan ini?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-red-500 to-rose-600 rounded-lg shadow-md hover:shadow-lg transition-all hover:from-red-600 hover:to-rose-700">
                                <i class="fas fa-trash mr-2"></i>
                                Batalkan
                            </button>
                        </form>
                    @endcan
                    <a href="{{ route('bookings.index') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
