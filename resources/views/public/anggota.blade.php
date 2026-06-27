@extends('layouts.public')
@section('title', 'Tim Medis - HRMC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <div class="section-divider mb-3"></div>
        <h1 class="font-heading font-bold text-3xl text-gray-900">Tim Medis Kami</h1>
        <p class="text-gray-500 mt-1">Kenali para profesional yang siap melayani Anda</p>
    </div>

    @if(count($staffs) > 0)
    <div class="space-y-10">
        @foreach($rankGroups as $rank)
            @php
                $members = $staffs->filter(fn($staff) => ($staff->pangkat ?? 'Trainee') === $rank);
            @endphp
            @if($members->count())
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <h2 class="font-heading font-bold text-xl text-gray-900">{{ $rank }}</h2>
                    <span class="bg-red-50 text-red-600 text-xs font-semibold px-3 py-1 rounded-full">{{ $members->count() }} anggota</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5">
                    @foreach($members as $staff)
                    <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-gray-100 card-hover hover:shadow-lg">
                        <div class="w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center text-3xl font-bold text-white" style="background:#e74c3c">
                            {{ strtoupper(substr($staff->username, 0, 1)) }}
                        </div>
                        <div class="font-heading font-bold text-sm text-gray-900">{{ $staff->username }}</div>
                        <div class="mt-2">
                            <span class="inline-block bg-red-50 text-red-600 text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $staff->pangkat ?? 'Trainee' }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-2">{{ ucfirst(str_replace('_', ' ', $staff->role)) }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>
    @else
    <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
        <div class="text-5xl mb-4">👥</div>
        <p class="text-gray-500 font-medium">Tim medis sedang dikonfigurasi. Mohon menunggu.</p>
    </div>
    @endif
</div>
@endsection
