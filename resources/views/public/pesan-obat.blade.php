@extends('layouts.public')
@section('title', 'Pesan Obat - HRMC')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <div class="section-divider mb-3"></div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Pesan Obat</h1>
        <p class="text-gray-500 mt-1">Isi formulir pemesanan obat. Akan diproses oleh apoteker kami.</p>
    </div>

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

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="/pesan-obat" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama (In-Character)</label>
                <input type="text" name="name" required placeholder="Nama karakter Anda"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('name') border-red-500 @enderror"
                    value="{{ old('name') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nomor Telepon</label>
                <input type="tel" name="phone" required placeholder="Nomor yang bisa dihubungi"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('phone') border-red-500 @enderror"
                    value="{{ old('phone') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Email (Opsional)</label>
                <input type="email" name="email" placeholder="Email Anda"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition"
                    value="{{ old('email') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pilih Obat</label>
                <select name="medicine_id" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition bg-white @error('medicine_id') border-red-500 @enderror">
                    <option value="">-- Pilih Obat --</option>
                    @foreach($medicines as $item)
                    <option value="{{ $item->id }}" @if(old('medicine_id') == $item->id) selected @endif>
                        {{ $item->name }} — Rp{{ number_format($item->price, 0, ',', '.') }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Jumlah</label>
                <input type="number" name="quantity" required min="1" value="{{ old('quantity', 1) }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition @error('quantity') border-red-500 @enderror">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Catatan (Opsional)</label>
                <textarea name="notes" rows="2" placeholder="Catatan tambahan..."
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition resize-none">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn-primary w-full py-3 rounded-xl font-heading font-bold text-sm uppercase tracking-wide">
                🛒 Kirim Pesanan
            </button>
        </form>
    </div>
</div>
@endsection