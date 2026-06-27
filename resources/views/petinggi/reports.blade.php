@extends('layouts.dashboard')
@section('title', 'Laporan - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Laporan</h1>
    <p class="text-gray-500 mt-1">Statistik dan laporan operasional HRMC</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="text-4xl mb-3">📊</div>
        <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Laporan Janji</h3>
        <p class="text-sm text-gray-500 mb-4">Data statistik janji dokter pelanggan: {{ $appointments }} data</p>
        <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Download Laporan</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="text-4xl mb-3">💊</div>
        <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Laporan Obat</h3>
        <p class="text-sm text-gray-500 mb-4">Data pesanan dan stok obat: {{ $orders }} pesanan, {{ $medicines }} obat</p>
        <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Download Laporan</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="text-4xl mb-3">👥</div>
        <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Data Staff</h3>
        <p class="text-sm text-gray-500 mb-4">Informasi dan statistik tenaga medis</p>
        <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Download Laporan</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="text-4xl mb-3">📈</div>
        <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Analisis</h3>
        <p class="text-sm text-gray-500 mb-4">Kesan pesan publik masuk: {{ $messages }} data</p>
        <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Lihat Analisis</button>
    </div>
</div>
@endsection
