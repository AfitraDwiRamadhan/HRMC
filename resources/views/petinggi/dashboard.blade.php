@extends('layouts.dashboard')
@section('title', 'Dashboard Petinggi - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Dashboard Manajemen</h1>
    <p class="text-gray-500 mt-1">Manajemen Rumah Sakit Roleplay</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-4xl mb-3">👨‍⚕️</div>
        <div class="font-heading font-bold text-2xl text-gray-900">{{ $totalStaff }}</div>
        <div class="text-sm text-gray-500 mt-1">Total Tenaga Medis</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-4xl mb-3">📅</div>
        <div class="font-heading font-bold text-2xl text-gray-900">{{ $totalAppointments }}</div>
        <div class="text-sm text-gray-500 mt-1">Total Janji</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-4xl mb-3">🛒</div>
        <div class="font-heading font-bold text-2xl text-gray-900">{{ $totalOrders }}</div>
        <div class="text-sm text-gray-500 mt-1">Total Pesanan Obat</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2"></div>
    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="font-heading font-bold text-lg text-gray-900 mb-4">⚙️ Menu Manajemen</div>
            <div class="space-y-2">
                <a href="{{ route('petinggi.staff') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm text-gray-700 font-medium">
                    👥 Kelola Staff
                </a>
                <a href="{{ route('petinggi.schedules') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm text-gray-700 font-medium">
                    📋 Jadwal
                </a>
                <a href="{{ route('petinggi.reports') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm text-gray-700 font-medium">
                    📊 Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
