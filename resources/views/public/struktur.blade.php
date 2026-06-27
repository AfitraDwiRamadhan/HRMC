@extends('layouts.public')
@section('title', 'Struktur Jabatan - HRMC')

@section('content')
<section class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="section-divider mb-3"></div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Struktur Jabatan</h1>
        <p class="text-gray-500 text-sm mt-2 max-w-2xl">
            Gambaran jalur rank dan pembagian peran internal HRMC untuk kebutuhan roleplay medis.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($ranks as $rank)
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-heading font-bold mb-4">
                {{ $loop->iteration }}
            </div>
            <h2 class="font-heading font-bold text-gray-900">{{ $rank['name'] }}</h2>
            <p class="text-sm text-gray-500 leading-relaxed mt-2">{{ $rank['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>
@endsection
