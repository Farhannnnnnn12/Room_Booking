@extends('layouts.app')

@section('title', 'Edit Ruangan')

@section('content')
<div class="max-w-4xl mx-auto py-8 sm:px-6 lg:px-8">
    <div class="px-4 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-3 mb-2">
                <a href="{{ route('rooms.show', $room) }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-4xl font-bold text-gray-900">Edit Ruangan</h1>
            </div>
            <p class="text-gray-600 ml-10">Perbarui informasi ruangan</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 bg-gradient-to-r from-yellow-50 to-amber-50 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-edit mr-2 text-yellow-600"></i>
                    Edit Informasi Ruangan
                </h2>
            </div>
            
            <form action="{{ route('rooms.update', $room) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <!-- Room Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2 text-indigo-600"></i>
                            Nama Ruangan
                        </label>
                        <input type="text" name="name" id="name" required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                            value="{{ old('name', $room->name) }}">
                    </div>

                    <!-- Capacity -->
                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-users mr-2 text-indigo-600"></i>
                            Kapasitas
                        </label>
                        <input type="number" name="capacity" id="capacity" required min="1"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                            value="{{ old('capacity', $room->capacity) }}">
                    </div>

                    <!-- Facilities -->
                    <div>
                        <label for="facilities" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-list-ul mr-2 text-indigo-600"></i>
                            Fasilitas
                        </label>
                        <textarea name="facilities" id="facilities" rows="4"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all resize-none">{{ old('facilities', $room->facilities) }}</textarea>
                    </div>

                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 pt-6 border-t border-gray-200">
                    @can('delete', $room)
                        <form action="{{ route('rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Hapus ruangan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-5 py-3 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow">
                                <i class="fas fa-trash mr-2"></i>Hapus Ruangan
                            </button>
                        </form>
                    @endcan
                    <a href="{{ route('rooms.show', $room) }}" class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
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
