@extends('layouts.app')

@section('title', 'Login - Sistem Informasi Akademik')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <!-- Theme Toggle Switch (Absolute Top Right) -->
    <div class="absolute top-6 right-6" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }">
        <div class="flex items-center justify-center transition-colors hover:bg-white/10 cursor-pointer rounded-full p-2"
             @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode); 
                     if (darkMode) document.documentElement.classList.add('dark'); 
                     else document.documentElement.classList.remove('dark');">
            
            <!-- Switch Container -->
            <div class="relative inline-flex items-center h-8 rounded-full w-16 transition-colors duration-200 focus:outline-none shadow-inner"
                 :class="darkMode ? 'bg-indigo-600' : 'bg-gray-200'"
                 :style="!darkMode && 'background-color: rgb(255, 235, 235); box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);'">
                 
                 <!-- Slider Circle -->
                <span :class="darkMode ? 'translate-x-9' : 'translate-x-1'"
                      class="absolute left-0 inline-flex items-center justify-center w-6 h-6 transform bg-white rounded-full transition-transform duration-200 shadow-md">
                    
                    <!-- Sun Icon (Light Mode) -->
                    <svg x-show="!darkMode" class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>

                    <!-- Moon Icon (Dark Mode) -->
                    <svg x-show="darkMode" class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="max-w-md w-full fade-in relative z-10">
        <!-- Logo / Header Section -->
        <div class="text-center mb-8">
            <div class="mx-auto mb-4">
                <!-- UNTAG Logo -->
                <img src="{{ asset('images/logo_untag.png') }}" alt="Logo UNTAG" class="h-24 w-24 mx-auto object-contain">
            </div>
            <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-2">
                Sistem Informasi Akademik
            </h2>
            <p class="text-gray-600 dark:text-gray-300 text-sm">
                Universitas 17 Agustus 1945 Surabaya
            </p>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                Silakan masuk untuk melanjutkan
            </p>
        </div>
        
        <!-- Login Card -->
        <div class="glass-card rounded-2xl shadow-2xl p-8 bg-white dark:bg-gray-800">
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Error message display -->
                @if ($errors->any())
                    <div class="rounded-lg bg-red-50 p-4 border-l-4 border-red-500">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm font-medium text-red-800">
                                {{ $errors->first() }}
                            </span>
                        </div>
                    </div>
                @endif

                <!-- Username field -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        Username
                    </label>
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input 
                            id="username" 
                            name="username" 
                            type="text" 
                            autocomplete="username" 
                            required 
                            class="input-field block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white" 
                            placeholder="Masukkan username"
                            value="{{ old('username') }}"
                        >
                    </div>
                </div>

                <!-- Password field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                        Password
                    </label>
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            autocomplete="current-password" 
                            required 
                            class="input-field block w-full pl-10 pr-12 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white" 
                            placeholder="Masukkan password"
                        >
                        <!-- Show/Hide Password Toggle -->
                        <div class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer" onclick="togglePassword()">
                            <svg id="eye-open" class="h-5 w-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-closed" class="h-5 w-5 text-gray-500 dark:text-gray-400 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Submit button -->
                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="btn-primary w-full flex justify-center items-center py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 bg-blue-600 hover:bg-blue-700 transition-colors"
                    >
                        <span>Masuk</span>
                        <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Footer text -->
        <p class="mt-6 text-center text-xs text-gray-500 dark:text-gray-400">
            &copy; 2025 UAS Pengembangan Aplikasi Web - UNTAG Surabaya
        </p>
    </div>
</div>
</div>

<script>
    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            passwordInput.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }
</script>
@endsection


