@extends('layouts.dashboard')
@section('title', 'Konten Publik - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Konten Publik</h1>
    <p class="text-gray-500 mt-1">Area manajemen tampilan publik untuk penambahan dan penghapusan konten depan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    @foreach($blocks as $block)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between gap-3 mb-3">
            <h2 class="font-heading font-bold text-lg text-gray-900">{{ $block['name'] }}</h2>
            <span class="bg-green-50 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">{{ $block['status'] }}</span>
        </div>
        <p class="text-sm text-gray-500 leading-relaxed mb-5">{{ $block['desc'] }}</p>
        <div class="flex gap-2">
            <button class="px-4 py-2 rounded-lg text-sm font-semibold bg-gray-100 text-gray-700">Edit</button>
            <button class="px-4 py-2 rounded-lg text-sm font-semibold bg-red-50 text-red-600">Nonaktifkan</button>
        </div>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-6">
    <h2 class="font-heading font-bold text-lg text-gray-900 mb-2">Catatan Implementasi</h2>
    <p class="text-sm text-gray-500 leading-relaxed">
        Konten sudah dipisahkan sebagai modul CMS. Fase berikutnya tinggal menyambungkan form ini ke tabel content blocks agar petinggi bisa mengubah hero, dokumentasi, layanan, dan informasi publik tanpa edit Blade.
    </p>
</div>
@endsection
