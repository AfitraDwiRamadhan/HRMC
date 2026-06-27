@extends('layouts.dashboard')
@section('title', 'Jadwal - HRMC')

@section('content')
<div class="mb-8">
    <h1 class="font-heading font-bold text-3xl text-gray-900">Jadwal Duty</h1>
    <p class="text-gray-500 mt-1">Kelola jadwal tenaga medis</p>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm mb-6">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-heading font-bold text-lg text-gray-900 mb-4">Input Jam Duty</h2>
        <form action="{{ route('petinggi.scheduleStore') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <select name="user_id" required class="px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white">
                <option value="">Pilih anggota</option>
                @foreach($staffs as $staff)
                <option value="{{ $staff->id }}">{{ $staff->username }} - {{ $staff->pangkat ?? ucfirst($staff->role) }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal" required class="px-4 py-3 border border-gray-200 rounded-xl text-sm">
            <input type="time" name="jam_mulai" required class="px-4 py-3 border border-gray-200 rounded-xl text-sm">
            <input type="time" name="jam_selesai" required class="px-4 py-3 border border-gray-200 rounded-xl text-sm">
            <input type="text" name="position" placeholder="Posisi duty, contoh EMS / IGD" class="px-4 py-3 border border-gray-200 rounded-xl text-sm">
            <select name="status" required class="px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white">
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <textarea name="keterangan" rows="2" placeholder="Keterangan duty" class="md:col-span-2 px-4 py-3 border border-gray-200 rounded-xl text-sm"></textarea>
            <button class="btn-primary px-5 py-3 rounded-xl text-sm font-semibold md:col-span-2">Simpan Jam Duty</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-heading font-bold text-lg text-gray-900 mb-4">Filter Data</h2>
        <form method="GET" class="space-y-3">
            <select name="user_id" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white">
                <option value="">Semua anggota</option>
                @foreach($staffs as $staff)
                <option value="{{ $staff->id }}" @selected((string) request('user_id') === (string) $staff->id)>{{ $staff->username }}</option>
                @endforeach
            </select>
            <select name="periode" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white">
                <option value="mingguan" @selected(request('periode', 'mingguan') === 'mingguan')>Mingguan</option>
                <option value="harian" @selected(request('periode') === 'harian')>Harian</option>
                <option value="bulanan" @selected(request('periode') === 'bulanan')>Bulanan</option>
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm">
            <button class="btn-primary w-full px-5 py-3 rounded-xl text-sm font-semibold">Terapkan Filter</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100" style="background:#fef2f2">
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Staff</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Tanggal</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Jam</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Posisi</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($schedules as $schedule)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-gray-900 font-semibold">{{ $schedule->user->username ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $schedule->tanggal->format('d M Y') }}</td>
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
                <td colspan="5" class="text-center py-12 text-gray-400">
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
