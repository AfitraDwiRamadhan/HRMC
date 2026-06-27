@extends('layouts.public')
@section('title', 'Ketersediaan Obat - HRMC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <div class="section-divider mb-3"></div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Ketersediaan Obat</h1>
        <p class="text-gray-500 mt-1">Cek stok obat dan alat medis yang tersedia saat ini</p>
    </div>

    {{-- Search --}}
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
        <input type="text" id="searchObat" placeholder="🔍 Cari nama obat atau alat medis..."
            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition">
    </div>

    {{-- Tabel Obat --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100" style="background:#fef2f2">
                    <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase tracking-wider">#</th>
                    <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase tracking-wider">Nama Obat</th>
                    <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase tracking-wider">Kategori</th>
                    <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase tracking-wider">Harga</th>
                    <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase tracking-wider">Status Stok</th>
                </tr>
            </thead>
            <tbody id="tabelObat" class="divide-y divide-gray-50">
                @forelse($medicines as $i => $item)
                <tr class="hover:bg-gray-50 transition row-obat">
                    <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $i + 1 }}</td>
                    <td class="px-6 py-4 font-semibold text-gray-900 nama-obat">{{ $item->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $item->category ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-900 font-semibold">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($item->stock > 50)
                            <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Tersedia ({{ $item->stock }})
                            </span>
                        @elseif($item->stock > 10)
                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Tersedia ({{ $item->stock }})
                            </span>
                        @elseif($item->stock > 0)
                            <span class="inline-flex items-center gap-1.5 bg-yellow-50 text-yellow-700 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Menipis ({{ $item->stock }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Habis
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-16 text-gray-400">
                        <div class="text-4xl mb-3">💊</div>
                        <p class="text-sm">Data obat belum tersedia.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchObat').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.row-obat').forEach(row => {
        const nama = row.querySelector('.nama-obat').textContent.toLowerCase();
        row.style.display = nama.includes(q) ? '' : 'none';
    });
});
</script>
@endsection