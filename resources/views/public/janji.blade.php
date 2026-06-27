@extends('layouts.public')
@section('title', 'Buat Janji Dokter - HRMC')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <div class="section-divider mb-3"></div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Buat Janji Dokter</h1>
        <p class="text-gray-500 mt-1">Isi formulir di bawah untuk membuat jadwal temu dengan dokter</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm mb-6">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm mb-6">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="/janji" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap (In-Character)</label>
                <input type="text" name="name" required placeholder="Nama karakter Anda"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('name') border-red-500 @enderror"
                    value="{{ old('name') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nomor Telepon</label>
                <input type="tel" name="phone" required placeholder="Nomor yang bisa dihubungi"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('phone') border-red-500 @enderror"
                    value="{{ old('phone') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Email (Opsional)</label>
                <input type="email" name="email" placeholder="Email Anda"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition"
                    value="{{ old('email') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Keluhan / Keperluan</label>
                <textarea name="keluhan" rows="3" required placeholder="Deskripsikan keluhan atau keperluan Anda..."
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition resize-none @error('keluhan') border-red-500 @enderror">{{ old('keluhan') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Tanggal & Waktu yang Diinginkan</label>
                <input type="datetime-local" name="tanggal_janji" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('tanggal_janji') border-red-500 @enderror"
                    value="{{ old('tanggal_janji') }}">
            </div>
            <button type="submit" class="btn-primary w-full py-3 rounded-xl font-heading font-bold text-sm uppercase tracking-wide">
                📅 Konfirmasi Janji
            </button>
        </form>
    </div>
</div>
@endsection