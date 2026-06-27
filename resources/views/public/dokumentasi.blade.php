@extends('layouts.public')
@section('title', 'Dokumentasi - HRMC')

@section('content')
<section class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="section-divider mb-3"></div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Dokumentasi Kegiatan</h1>
        <p class="text-gray-500 text-sm mt-2 max-w-2xl">
            Arsip aktivitas HRMC, mulai dari duty EMS, pelatihan medis, sampai pengelolaan farmasi.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($dokumentasi as $dok)
        <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
            @if($dok->foto)
            <img src="{{ asset('storage/'.$dok->foto) }}" alt="{{ $dok->judul }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-red-50 flex items-center justify-center">
                <span class="font-heading font-bold text-red-600 text-3xl">HRMC</span>
            </div>
            @endif
            <div class="p-5">
                <div class="text-xs text-gray-400 mb-2">{{ \Carbon\Carbon::parse($dok->tanggal)->format('d M Y') }}</div>
                <h2 class="font-heading font-bold text-gray-900">{{ $dok->judul }}</h2>
                <p class="text-sm text-gray-500 leading-relaxed mt-2">{{ $dok->deskripsi }}</p>
            </div>
        </article>
        @empty
        <div class="col-span-3 text-center py-12 text-gray-400">
            <p class="text-sm">Belum ada dokumentasi kegiatan.</p>
        </div>
        @endforelse
    </div>
</section>
@endsection
