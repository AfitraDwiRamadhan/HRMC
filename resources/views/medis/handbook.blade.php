@extends('layouts.dashboard')
@section('title', 'Handbook - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Handbook Tenaga Medis</h1>
    <p class="text-gray-500 mt-1">SOP ringkas untuk duty, tindakan darurat, obat, alat medis, pangkat, dan operasi.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach($sections as $section)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-heading font-bold text-lg text-gray-900 mb-4">{{ $section['title'] }}</h2>
        <ul class="space-y-3">
            @foreach($section['items'] as $item)
            <li class="flex gap-3 text-sm text-gray-600">
                <span class="mt-1 w-2 h-2 rounded-full flex-shrink-0" style="background:#e74c3c"></span>
                <span>{{ $item }}</span>
            </li>
            @endforeach
        </ul>
    </div>
    @endforeach
</div>
@endsection
