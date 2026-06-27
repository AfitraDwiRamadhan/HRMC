@extends('layouts.public')

@section('title', 'Login - HAPPINESS ROLEPLAY MEDICAL CENTER')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-red-50 via-white to-red-50 flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">
        
        {{-- LOGO & HEADING --}}
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center justify-center gap-2 mb-4">
                <div class="w-16 h-16 flex items-center justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo HRMC" class="w-full h-full object-contain">
                </div>
            </a>
            <h1 class="text-3xl font-heading font-bold text-gray-900 mb-1">HRMC Staff Portal</h1>
            <p class="text-gray-500">Login untuk mengakses dashboard internal</p>
        </div>

        {{-- ERROR MESSAGE --}}
        @if ($errors->any() || session('error'))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <p class="text-red-700 text-sm font-medium">
                    {{ session('error') ?? $errors->first() }}
                </p>
            </div>
        @endif

        {{-- LOGIN FORM --}}
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
            <form method="POST" action="/login" class="space-y-5">
                @csrf

                {{-- USERNAME --}}
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        Username
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                        placeholder="Masukkan username"
                        required
                        autofocus
                    >
                    @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                        placeholder="Masukkan password"
                        required
                    >
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SUBMIT BUTTON --}}
                <button
                    type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg transition transform hover:scale-105 active:scale-95 mt-6"
                >
                    🔓 Login
                </button>
            </form>

            {{-- DIVIDER --}}
            <div class="flex items-center gap-3 my-6">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-gray-400 text-xs">atau</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            {{-- DEMO CREDENTIALS --}}
            <div class="bg-blue-50 rounded-lg p-4 text-center">
                <p class="text-xs font-semibold text-blue-900 mb-2">Demo Credentials</p>
                <div class="space-y-1 text-xs text-blue-700 font-mono">
                    <p><strong>Medical:</strong> dokter_rp / password123</p>
                    <p><strong>Pharmacy:</strong> apoteker_rp / password123</p>
                    <p><strong>Management:</strong> petinggi_rp / password123</p>
                </div>
            </div>
        </div>

        {{-- BACK LINK --}}
        <div class="text-center mt-6">
            <a href="/" class="text-gray-600 hover:text-red-600 transition text-sm font-medium">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

@endsection