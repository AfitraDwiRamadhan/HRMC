@extends('layouts.dashboard')

@section('title', 'Medical Dashboard')

@section('content')

<div class="space-y-6">
    <h1 class="text-3xl font-heading font-bold text-gray-900">👨‍⚕️ Medical Staff Dashboard</h1>
    
    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="text-gray-500 text-sm font-semibold">Jadwal Hari Ini</div>
            <div class="text-4xl font-bold text-blue-600 mt-2">{{ \App\Models\Schedule::where('user_id', auth()->id())->count() }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="text-gray-500 text-sm font-semibold">Appointment Pending</div>
            <div class="text-4xl font-bold text-green-600 mt-2">{{ \App\Models\Appointment::where('status', 'pending')->count() }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="text-gray-500 text-sm font-semibold">Pangkat Saat Ini</div>
            <div class="text-xl font-bold text-purple-600 mt-2">{{ auth()->user()->pangkat }}</div>
        </div>
    </div>

    {{-- QUICK ACTIONS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="/dashboard/medis/jadwal" class="block bg-blue-50 hover:bg-blue-100 rounded-lg p-6 transition border border-blue-200">
            <div class="text-blue-900 font-semibold">📅 Lihat Jadwal</div>
            <div class="text-blue-700 text-sm mt-1">Kelola jadwal duty bulanan</div>
        </a>
        <a href="/dashboard/medis/handbook" class="block bg-green-50 hover:bg-green-100 rounded-lg p-6 transition border border-green-200">
            <div class="text-green-900 font-semibold">📖 Handbook</div>
            <div class="text-green-700 text-sm mt-1">Akses pengetahuan & SOP</div>
        </a>
        <a href="/dashboard/medis/ujian" class="block bg-purple-50 hover:bg-purple-100 rounded-lg p-6 transition border border-purple-200">
            <div class="text-purple-900 font-semibold">✍️ Ujian Kenaikan Pangkat</div>
            <div class="text-purple-700 text-sm mt-1">Ikuti ujian promosi</div>
        </a>
        <div class="block bg-gray-50 rounded-lg p-6 border border-gray-200">
            <div class="text-gray-900 font-semibold">⭐ Rank System</div>
            <div class="text-gray-700 text-sm mt-1">Coming soon...</div>
        </div>
    </div>

    {{-- RECENT ACTIVITY --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Aktivitas Terbaru</h2>
        <div class="text-center text-gray-500 py-8">
            <p>Belum ada aktivitas</p>
        </div>
    </div>
</div>

@endsection