@extends('layouts.dashboard')
@section('title', 'Pesanan Obat - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Pesanan Obat</h1>
    <p class="text-gray-500 mt-1">Kelola pesanan obat dari pelanggan</p>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm mb-6">
    ✅ {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100" style="background:#fef2f2">
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">#</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Pembeli</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Obat</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Qty</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Total</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Status</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $order->id }}</td>
                <td class="px-6 py-4 text-gray-900 font-semibold">{{ $order->name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $order->medicine->name ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-900">{{ $order->quantity }}</td>
                <td class="px-6 py-4 text-gray-900 font-semibold">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <form action="{{ route('apoteker.updateOrder', $order->id) }}" method="POST" class="inline-flex">
                        @csrf
                        <select name="status" class="text-xs px-2 py-1 rounded border border-gray-200 focus:border-red-400" onchange="this.form.submit()">
                            <option value="pending" @if($order->status === 'pending') selected @endif>Pending</option>
                            <option value="confirmed" @if($order->status === 'confirmed') selected @endif>Confirmed</option>
                            <option value="delivered" @if($order->status === 'delivered') selected @endif>Delivered</option>
                            <option value="cancelled" @if($order->status === 'cancelled') selected @endif>Cancelled</option>
                        </select>
                    </form>
                </td>
                <td class="px-6 py-4">
                    <button class="text-red-600 hover:text-red-800 font-semibold text-sm">Detail</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-12 text-gray-400">
                    <div class="text-4xl mb-2">🛒</div>
                    <p class="text-sm">Belum ada pesanan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($orders instanceof \Illuminate\Pagination\Paginator && $orders->hasPages())
<div class="mt-6">
    {{ $orders->links() }}
</div>
@endif
@endsection
