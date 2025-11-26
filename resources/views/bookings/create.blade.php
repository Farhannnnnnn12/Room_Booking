@extends('layouts.app')

@section('title', 'Buat Pemesanan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-200 py-8 relative">
    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="max-w-4xl mx-auto py-8 sm:px-6 lg:px-8 relative z-10">
        <!-- Header -->
        <div class="mb-8 px-4 sm:px-0 animate-fade-up">
            <div class="flex items-center space-x-4 mb-2">
                <a href="{{ url()->previous(route('bookings.index')) }}" class="text-slate-400 hover:text-blue-400 transition-colors group">
                    <i class="fas fa-arrow-left text-2xl transition-transform group-hover:-translate-x-1"></i>
                </a>
                <h1 class="text-4xl font-bold text-white drop-shadow-lg">Buat Pemesanan Ruangan</h1>
            </div>
            <p class="text-slate-300 ml-12">Isi form di bawah untuk membuat pemesanan ruangan baru.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-slate-800/50 backdrop-blur-sm rounded-2xl shadow-2xl border border-slate-700 overflow-hidden animate-fade-up animation-delay-100">
            <div class="px-6 py-5 bg-slate-800 border-b border-slate-700">
                <h2 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-calendar-plus mr-3 text-indigo-400"></i>
                    Informasi Pemesanan
                </h2>
            </div>
            
            <form action="{{ route('bookings.store') }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-6">
                    <!-- Base styles for form inputs -->
                    @php
                        $inputStyle = 'w-full px-4 py-3 bg-slate-900/70 border border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all placeholder-slate-500';
                    @endphp

                    <!-- Room Selection -->
                    <div>
                        <label for="room_id" class="block text-sm font-semibold text-slate-300 mb-2">Pilih Ruangan</label>
                        <select name="room_id" id="room_id" required class="{{ $inputStyle }}">
                            <option value="" disabled selected>-- Pilih Ruangan --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id', request('room_id')) == $room->id ? 'selected' : '' }}>
                                    {{ $room->name }} (Kapasitas: {{ $room->capacity }} orang)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date Selection -->
                    <div>
                        <label for="booking_date" class="block text-sm font-semibold text-slate-300 mb-2">Tanggal Pemesanan</label>
                        <input type="date" name="booking_date" id="booking_date" required class="{{ $inputStyle }}"
                            value="{{ old('booking_date') }}" min="{{ date('Y-m-d') }}" style="color-scheme: dark;">
                    </div>

                    <!-- Time Selection -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="start_time" class="block text-sm font-semibold text-slate-300 mb-2">Waktu Mulai</label>
                            <input type="time" name="start_time" id="start_time" required class="{{ $inputStyle }}"
                                value="{{ old('start_time') }}" style="color-scheme: dark;">
                        </div>
                        <div>
                            <label for="end_time" class="block text-sm font-semibold text-slate-300 mb-2">Waktu Selesai</label>
                            <input type="time" name="end_time" id="end_time" required class="{{ $inputStyle }}"
                                value="{{ old('end_time') }}" style="color-scheme: dark;">
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div>
                        <label for="purpose" class="block text-sm font-semibold text-slate-300 mb-2">Tujuan Pemesanan</label>
                        <textarea name="purpose" id="purpose" rows="4" required class="{{ $inputStyle }} resize-none"
                            placeholder="Contoh: Rapat koordinasi, Presentasi, Workshop, dll">{{ old('purpose') }}</textarea>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-4 pt-6 border-t border-slate-700">
                    <a href="{{ url()->previous(route('bookings.index')) }}" class="inline-flex items-center justify-center px-6 py-3 text-sm font-medium text-slate-200 bg-slate-700/50 rounded-lg hover:bg-slate-600/50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center px-8 py-3 text-base font-semibold text-white bg-gradient-to-r from-blue-600 to-cyan-500 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 hover:from-blue-700 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-900 focus:ring-blue-500">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Buat Pemesanan
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-500/10 border-l-4 border-blue-400 p-4 rounded-r-lg animate-fade-up animation-delay-200">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-300 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-200">
                        <strong>Catatan:</strong> Setelah mengisi form, pemesanan Anda akan menunggu persetujuan dari admin. Status pemesanan dapat dilihat di halaman "Pemesanan Saya".
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const roomId = urlParams.get('room_id');
        if (roomId) {
            const select = document.getElementById('room_id');
            if (select) {
                select.value = roomId;
            }
        }
    });
</script>
@endpush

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
.animation-delay-100 { animation-delay: 100ms; }
.animation-delay-200 { animation-delay: 200ms; }
</style>
@endpush