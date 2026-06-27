@extends('layouts.public')
@section('title', 'Kesan & Pesan - HRMC')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <div class="section-divider mb-3"></div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Kesan & Pesan</h1>
        <p class="text-gray-500 mt-1">Sampaikan masukan dan kesan Anda untuk HRMC</p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-10">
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

        <form action="/kesan-pesan" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama Anda</label>
                <input type="text" name="name" required placeholder="Nama Anda"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('name') border-red-500 @enderror"
                    value="{{ old('name') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Email</label>
                <input type="email" name="email" required placeholder="Email Anda"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('email') border-red-500 @enderror"
                    value="{{ old('email') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pesan</label>
                <textarea name="message" rows="4" required placeholder="Tulis kesan dan pesan Anda..."
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition resize-none @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn-primary px-8 py-3 rounded-xl font-heading font-bold text-sm uppercase tracking-wide">
                ✉️ Kirim Pesan
            </button>
        </form>
    </div>

    {{-- List Kesan & Pesan --}}
    <h2 class="font-heading font-bold text-lg text-gray-900 mb-5">Pesan Masuk</h2>
    <div class="space-y-4">
        @forelse($messages as $msg)
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex gap-4">
            <div class="w-10 h-10 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-sm" style="background:#e74c3c">
                {{ strtoupper(substr($msg->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="font-semibold text-sm text-gray-900">{{ $msg->name }}</div>
                <div class="text-xs text-gray-400 mb-2">{{ $msg->created_at->diffForHumans() }}</div>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $msg->message }}</p>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400">
            <div class="text-4xl mb-3">💬</div>
            <p class="text-sm">Belum ada pesan. Jadilah yang pertama!</p>
        </div>
        @endforelse
    </div>
</div>
@endsection