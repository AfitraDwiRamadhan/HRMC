@extends('layouts.dashboard')
@section('title', 'Dashboard Apoteker - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Dashboard Apoteker</h1>
    <p class="text-gray-500 mt-1">Manajemen stok dan pesanan obat</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-4xl mb-3">🛒</div>
        <div class="font-heading font-bold text-2xl text-gray-900">{{ $pendingOrders }}</div>
        <div class="text-sm text-gray-500 mt-1">Pesanan Tertunda</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-4xl mb-3">💊</div>
        <div class="font-heading font-bold text-2xl text-gray-900">{{ $totalMedicines }}</div>
        <div class="text-sm text-gray-500 mt-1">Total Obat Aktif</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-4xl mb-3">⚠️</div>
        <div class="font-heading font-bold text-2xl text-gray-900">{{ count($lowStockMedicines) }}</div>
        <div class="text-sm text-gray-500 mt-1">Stok Menipis</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-sm text-gray-500 font-semibold">Penjualan Bulan Ini</div>
        <div class="font-heading font-bold text-xl text-gray-900 mt-2">Rp{{ number_format($monthlySales, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="text-sm text-gray-500 font-semibold">Total Penjualan</div>
        <div class="font-heading font-bold text-xl text-gray-900 mt-2">Rp{{ number_format($totalSales, 0, ',', '.') }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="font-heading font-bold text-lg text-gray-900 mb-4">⚠️ Obat dengan Stok Menipis</div>
            @if(count($lowStockMedicines) > 0)
            <div class="space-y-3">
                @foreach($lowStockMedicines as $medicine)
                <div class="border border-yellow-100 rounded-lg p-4 flex justify-between items-start bg-yellow-50">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $medicine->name }}</div>
                        <div class="text-sm text-gray-500">{{ $medicine->category }}</div>
                    </div>
                    <span class="bg-yellow-200 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full">{{ $medicine->stock }} Unit</span>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-400">
                <div class="text-4xl mb-2">✅</div>
                <p class="text-sm">Semua stok dalam kondisi baik</p>
            </div>
            @endif
        </div>
    </div>
    
    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="font-heading font-bold text-lg text-gray-900 mb-4">⚙️ Menu</div>
            <div class="space-y-2">
                <a href="{{ route('apoteker.orders') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm text-gray-700 font-medium">
                    🛒 Pesanan Obat
                </a>
                <a href="{{ route('apoteker.inventory') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 transition text-sm text-gray-700 font-medium">
                    📦 Inventory
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
