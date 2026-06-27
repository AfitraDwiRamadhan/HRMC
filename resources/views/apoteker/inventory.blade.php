@extends('layouts.dashboard')
@section('title', 'Inventory - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Inventory Obat</h1>
    <p class="text-gray-500 mt-1">Kelola stok dan informasi obat</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100" style="background:#fef2f2">
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">#</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Nama Obat</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Kategori</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Stok</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Harga</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($medicines as $medicine)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $medicine->id }}</td>
                <td class="px-6 py-4 text-gray-900 font-semibold">{{ $medicine->name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $medicine->category ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-900 font-semibold">{{ $medicine->stock }}</td>
                <td class="px-6 py-4 text-gray-900">Rp{{ number_format($medicine->price, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    @if($medicine->stock > 50)
                        <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Banyak
                        </span>
                    @elseif($medicine->stock > 10)
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Normal
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 bg-yellow-50 text-yellow-700 text-xs font-semibold px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Menipis
                        </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-12 text-gray-400">
                    <div class="text-4xl mb-2">💊</div>
                    <p class="text-sm">Belum ada data obat</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($medicines instanceof \Illuminate\Pagination\Paginator && $medicines->hasPages())
<div class="mt-6">
    {{ $medicines->links() }}
</div>
@endif
@endsection
