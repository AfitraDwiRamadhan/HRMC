@extends('layouts.dashboard')
@section('title', 'Jadwal - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Jadwal Saya</h1>
    <p class="text-gray-500 mt-1">Daftar jadwal duty harian, mingguan, dan bulanan</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase mb-2">Periode</label>
            <select name="periode" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white">
                <option value="harian" @selected($period === 'harian')>Harian</option>
                <option value="mingguan" @selected($period === 'mingguan')>Mingguan</option>
                <option value="bulanan" @selected($period === 'bulanan')>Bulanan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase mb-2">Tanggal Acuan</label>
            <input type="date" name="tanggal" value="{{ $date->toDateString() }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm">
        </div>
        <button class="btn-primary px-5 py-3 rounded-xl text-sm font-semibold">Filter Jadwal</button>
        <div class="bg-red-50 text-red-700 rounded-xl px-4 py-3">
            <div class="text-xs font-semibold">Estimasi Duty</div>
            <div class="font-heading font-bold text-lg">{{ $totalDutyHours }} jam</div>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100" style="background:#fef2f2">
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Tanggal</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Jam</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Posisi</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($schedules as $schedule)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-gray-900 font-semibold">{{ $schedule->tanggal->format('d M Y') }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $schedule->jam_mulai }} - {{ $schedule->jam_selesai }}</td>
                <td class="px-6 py-4 text-gray-700">{{ $schedule->position ?? '-' }}</td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> {{ ucfirst($schedule->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-12 text-gray-400">
                    <div class="text-4xl mb-2">📅</div>
                    <p class="text-sm">Belum ada jadwal</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($schedules instanceof \Illuminate\Pagination\Paginator && $schedules->hasPages())
<div class="mt-6">
    {{ $schedules->links() }}
</div>
@endif
@endsection
