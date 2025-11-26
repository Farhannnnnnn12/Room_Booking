@extends('layouts.app')

@section('title', 'Edit Pemesanan')

@section('content')
<div class="max-w-4xl mx-auto py-8 sm:px-6 lg:px-8">
    <div class="px-4 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-3 mb-2">
                <a href="{{ route('bookings.show', $booking) }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-4xl font-bold text-gray-900">Edit Pemesanan</h1>
            </div>
            <p class="text-gray-600 ml-10">Perbarui informasi pemesanan ruangan</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 bg-gradient-to-r from-yellow-50 to-amber-50 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-edit mr-2 text-yellow-600"></i>
                    Edit Informasi Pemesanan
                </h2>
            </div>
            
            <form action="{{ route('bookings.update', $booking) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <!-- Room Selection -->
                    <div>
                        <label for="room_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-door-open mr-2 text-indigo-600"></i>
                            Pilih Ruangan
                        </label>
                        <select name="room_id" id="room_id" required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all bg-white">
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                                    {{ $room->name }} (Kapasitas: {{ $room->capacity }} orang)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date Selection -->
                    <div>
                        <label for="booking_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2 text-indigo-600"></i>
                            Tanggal Pemesanan
                        </label>
                        <input type="date" name="booking_date" id="booking_date" required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                            value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}" min="{{ date('Y-m-d') }}">
                    </div>

                    <!-- Time Selection -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="start_time" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-clock mr-2 text-indigo-600"></i>
                                Waktu Mulai
                            </label>
                            <input type="time" name="start_time" id="start_time" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                                value="{{ old('start_time', \Carbon\Carbon::parse($booking->start_time)->format('H:i')) }}">
                        </div>

                        <div>
                            <label for="end_time" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-clock mr-2 text-indigo-600"></i>
                                Waktu Selesai
                            </label>
                            <input type="time" name="end_time" id="end_time" required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                                value="{{ old('end_time', \Carbon\Carbon::parse($booking->end_time)->format('H:i')) }}">
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div>
                        <label for="purpose" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-info-circle mr-2 text-indigo-600"></i>
                            Tujuan Pemesanan
                        </label>
                        <textarea name="purpose" id="purpose" rows="4" required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all resize-none">{{ old('purpose', $booking->purpose) }}</textarea>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('bookings.show', $booking) }}" class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
