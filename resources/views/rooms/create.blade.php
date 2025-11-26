@extends('layouts.app')

@section('title', 'Tambah Ruangan')

@section('content')
<div class="max-w-4xl mx-auto py-8 sm:px-6 lg:px-8">
    <div class="px-4 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-3 mb-2">
                <a href="{{ route('rooms.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-4xl font-bold text-gray-900">Tambah Ruangan Baru</h1>
            </div>
            <p class="text-gray-600 ml-10">Isi form di bawah untuk menambahkan ruangan baru ke sistem</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-door-open mr-2 text-indigo-600"></i>
                    Informasi Ruangan
                </h2>
            </div>
            
            <form action="{{ route('rooms.store') }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-6">
                    <!-- Room Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2 text-indigo-600"></i>
                            Nama Ruangan
                        </label>
                        <input type="text" name="name" id="name" required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                            placeholder="Contoh: Ruang Kelas A101" value="{{ old('name') }}">
                        <p class="mt-2 text-sm text-gray-500">Masukkan nama ruangan yang jelas dan mudah diingat</p>
                    </div>

                    <!-- Capacity -->
                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-users mr-2 text-indigo-600"></i>
                            Kapasitas
                        </label>
                        <input type="number" name="capacity" id="capacity" required min="1"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                            placeholder="Contoh: 40" value="{{ old('capacity') }}">
                        <p class="mt-2 text-sm text-gray-500">Jumlah maksimal orang yang dapat menampung ruangan ini</p>
                    </div>

                    <!-- Facilities -->
                    <div>
                        <label for="facilities" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-list-ul mr-2 text-indigo-600"></i>
                            Fasilitas
                        </label>
                        <textarea name="facilities" id="facilities" rows="4"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all resize-none"
                            placeholder="Contoh: Proyektor, Papan Tulis, AC, Sound System, Internet">{{ old('facilities') }}</textarea>
                        <p class="mt-2 text-sm text-gray-500">Jelaskan fasilitas yang tersedia di ruangan ini (pisahkan dengan koma)</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('rooms.index') }}" class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Ruangan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
