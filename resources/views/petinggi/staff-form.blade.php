@extends('layouts.dashboard')
@section('title', 'Tambah Staff - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Tambah Staff Baru</h1>
    <p class="text-gray-500 mt-1">Daftarkan tenaga medis baru ke sistem</p>
</div>

<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    <form action="{{ route('petinggi.staffStore') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Username</label>
            <input type="text" name="username" required placeholder="Username unik untuk login"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('username') border-red-500 @enderror"
                value="{{ old('username') }}">
            @error('username')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Password</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('password') border-red-500 @enderror">
            @error('password')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Role</label>
            <select name="role" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition bg-white @error('role') border-red-500 @enderror">
                <option value="tenaga_medis" @if(old('role') === 'tenaga_medis') selected @endif>Tenaga Medis</option>
                <option value="apoteker" @if(old('role') === 'apoteker') selected @endif>Apoteker</option>
                <option value="petinggi" @if(old('role') === 'petinggi') selected @endif>Petinggi Medis</option>
            </select>
            @error('role')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pangkat (Opsional)</label>
            <input type="text" name="pangkat" placeholder="Kosongkan untuk Trainee"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition"
                value="{{ old('pangkat') }}">
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="btn-primary px-6 py-3 rounded-xl font-heading font-bold text-sm uppercase tracking-wide">
                ✅ Tambah Staff
            </button>
            <a href="{{ route('petinggi.staff') }}" class="px-6 py-3 rounded-xl font-semibold text-sm bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                ❌ Batal
            </a>
        </div>
    </form>
</div>
@endsection
