@extends('layouts.dashboard')
@section('title', 'Profile - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Profile</h1>
    <p class="text-gray-500 mt-1">Identitas internal dan ringkasan duty.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="w-20 h-20 rounded-full flex items-center justify-center text-3xl font-heading font-bold text-white mb-4" style="background:#e74c3c">
            {{ strtoupper(substr($user->username, 0, 1)) }}
        </div>
        <h2 class="font-heading font-bold text-xl text-gray-900">{{ $user->username }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</p>
        <span class="inline-block bg-red-50 text-red-600 text-xs font-semibold px-3 py-1 rounded-full mt-4">
            {{ $user->pangkat ?? 'Trainee' }}
        </span>
    </div>

    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm text-gray-500 font-semibold">Total Jadwal</div>
            <div class="font-heading font-bold text-3xl text-gray-900 mt-2">{{ $totalSchedules }}</div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm text-gray-500 font-semibold">Duty Published</div>
            <div class="font-heading font-bold text-3xl text-gray-900 mt-2">{{ $publishedSchedules }}</div>
        </div>
    </div>
</div>
@endsection
