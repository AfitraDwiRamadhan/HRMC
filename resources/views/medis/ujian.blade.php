@extends('layouts.dashboard')
@section('title', 'Ujian Kenaikan Pangkat - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Ujian Kenaikan Pangkat</h1>
    <p class="text-gray-500 mt-1">Ujian dibuka setelah target jam duty terpenuhi.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-sm text-gray-500 font-semibold">Jam Duty Tercatat</div>
        <div class="font-heading font-bold text-3xl text-gray-900 mt-2">{{ $dutyHours }} jam</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-sm text-gray-500 font-semibold">Target Minimal</div>
        <div class="font-heading font-bold text-3xl text-gray-900 mt-2">{{ $targetHours }} jam</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-sm text-gray-500 font-semibold">Status</div>
        <div class="font-heading font-bold text-xl mt-2 {{ $eligible ? 'text-green-600' : 'text-yellow-600' }}">
            {{ $eligible ? 'Memenuhi Syarat' : 'Belum Memenuhi' }}
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    @if($eligible)
    <h2 class="font-heading font-bold text-lg text-gray-900 mb-2">Form Ujian Siap Dibuka</h2>
    <p class="text-sm text-gray-500 mb-5">Sistem bank soal bisa dipasang pada fase berikutnya. Saat ini status kelayakan sudah dihitung dari duty.</p>
    <button class="btn-primary px-5 py-3 rounded-xl text-sm font-semibold">Mulai Ujian</button>
    @else
    <h2 class="font-heading font-bold text-lg text-gray-900 mb-2">Duty Belum Cukup</h2>
    <p class="text-sm text-gray-500">Tambah jam duty hingga mencapai target untuk membuka ujian kenaikan jabatan.</p>
    @endif
</div>
@endsection
