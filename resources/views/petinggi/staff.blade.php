@extends('layouts.dashboard')
@section('title', 'Kelola Staff - HRMC')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Kelola Staff</h1>
        <p class="text-gray-500 mt-1">Manajemen data tenaga medis</p>
    </div>
    <a href="{{ route('petinggi.staffCreate') }}" class="btn-primary px-6 py-2.5 rounded-lg font-semibold text-sm">
        + Tambah Staff
    </a>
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
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Username</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Role</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Pangkat</th>
                <th class="text-left px-6 py-4 font-heading font-bold text-gray-700 text-xs uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($staffs as $staff)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-gray-900 font-semibold">{{ $staff->username }}</td>
                <td class="px-6 py-4 text-gray-500">
                    <span class="inline-block bg-blue-50 text-blue-600 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ ucfirst($staff->role) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-700">{{ $staff->pangkat ?? '-' }}</td>
                <td class="px-6 py-4 flex gap-2">
                    <button class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Edit</button>
                    <button class="text-red-600 hover:text-red-800 font-semibold text-sm">Hapus</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-12 text-gray-400">
                    <div class="text-4xl mb-2">👥</div>
                    <p class="text-sm">Belum ada staff</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($staffs instanceof \Illuminate\Pagination\Paginator && $staffs->hasPages())
<div class="mt-6">
    {{ $staffs->links() }}
</div>
@endif
@endsection
