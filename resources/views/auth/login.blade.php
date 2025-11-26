@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 relative overflow-hidden">
    <!-- Animated Background Orbs -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 right-0 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 4s;"></div>
    </div>

    <div class="max-w-md w-full relative z-10">
        <!-- Logo & Header -->
        <div class="text-center mb-8 animate-fade-down">
            <div class="mx-auto w-20 h-20 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center shadow-2xl mb-4 transform hover:scale-110 transition-transform animate-glow-pulse">
                <i class="fas fa-calendar-check text-white text-3xl"></i>
            </div>
            <h2 class="text-4xl font-extrabold text-white mb-2 drop-shadow-lg">
                Selamat Datang
            </h2>
            <p class="text-slate-300">Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        <!-- Login Card -->
        <div class="bg-gradient-to-br from-slate-800/80 to-slate-700/80 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-slate-700/50 animate-scale-in">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                
                <!-- Email Field -->
                <div class="animate-slide-in-left" style="animation-delay: 0.1s;">
                    <label for="email" class="block text-sm font-medium text-slate-200 mb-2">
                        <i class="fas fa-envelope mr-2 text-blue-400"></i>
                        Email
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            class="appearance-none block w-full px-4 py-3 pl-11 bg-slate-700/50 border border-slate-600/50 rounded-lg placeholder-slate-500 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-slate-700/60"
                            placeholder="nama@kampus.ac.id" 
                            value="{{ old('email') }}">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-slate-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="animate-slide-in-left" style="animation-delay: 0.2s;">
                    <label for="password" class="block text-sm font-medium text-slate-200 mb-2">
                        <i class="fas fa-lock mr-2 text-blue-400"></i>
                        Password
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="appearance-none block w-full px-4 py-3 pl-11 bg-slate-700/50 border border-slate-600/50 rounded-lg placeholder-slate-500 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all hover:bg-slate-700/60"
                            placeholder="Masukkan password">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-slate-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="animate-slide-in-left" style="animation-delay: 0.4s;">
                    <button type="submit" 
                        class="group relative w-full flex justify-center items-center py-3 px-4 border border-transparent text-base font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-900 focus:ring-blue-500 shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk
                    </button>
                </div>
            </form>

            <!-- Motivational Section -->
            <div class="mt-6 pt-6 border-t border-slate-600/50 animate-slide-in-right" style="animation-delay: 0.5s;">
                <p class="text-sm text-center text-slate-300 mb-3">"Cepat, Aman, dan Mudah!"</p>
                <div class="flex items-center justify-center space-x-4">
                    <div class="p-4 bg-blue-500/10 rounded-lg shadow-lg hover:shadow-xl transition-transform transform hover:scale-105">
                        <i class="fas fa-clock text-blue-400 text-2xl"></i>
                        <p class="text-xs text-slate-300 mt-2">Cepat</p>
                    </div>
                    <div class="p-4 bg-green-500/10 rounded-lg shadow-lg hover:shadow-xl transition-transform transform hover:scale-105">
                        <i class="fas fa-shield-alt text-green-400 text-2xl"></i>
                        <p class="text-xs text-slate-300 mt-2">Aman</p>
                    </div>
                    <div class="p-4 bg-yellow-500/10 rounded-lg shadow-lg hover:shadow-xl transition-transform transform hover:scale-105">
                        <i class="fas fa-thumbs-up text-yellow-400 text-2xl"></i>
                        <p class="text-xs text-slate-300 mt-2">Mudah</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <p class="mt-6 text-center text-sm text-slate-400 animate-fade-down" style="animation-delay: 0.6s;">
            Sistem Booking Ruangan Kampus © {{ date('Y') }}
        </p>
    </div>
</div>
@endsection
