@extends('layouts.public')
@section('title', 'Beranda - HRMC')

@section('content')

{{-- HERO --}}
<section class="hero-bg text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="max-w-3xl animate-fade-up">
            <span class="hero-badge inline-block text-xs font-semibold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
                Roleplay Medical Center
            </span>
            <h1 class="font-heading font-900 text-5xl md:text-6xl leading-tight mb-4">
                HAPPINESS<br>
                <span class="text-red-200">MEDICAL</span><br>
                CENTER
            </h1>
            <p class="text-red-100 text-lg leading-relaxed mb-8 max-w-xl">
                Portal rumah sakit roleplay terpadu untuk layanan EMS, appointment, farmasi, dan informasi tenaga medis HRMC.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="/janji" class="bg-red-950 hover:bg-red-900 text-white font-heading font-bold px-6 py-3 rounded-xl text-sm uppercase tracking-wide transition border" style="border-color:rgba(255,255,255,0.20)">
                    Emergency Call
                </a>
                <a href="/janji" class="bg-white font-heading font-bold px-6 py-3 rounded-xl text-sm uppercase tracking-wide transition hover:bg-red-50" style="color:#e74c3c">
                    📅 Buat Janji Dokter
                </a>
                <a href="/pesan-obat" class="bg-red-800 hover:bg-red-900 text-white font-heading font-bold px-6 py-3 rounded-xl text-sm uppercase tracking-wide transition">
                    💊 Pesan Obat
                </a>
                <a href="/daftar" class="border-2 hero-border-soft hover:border-white text-white font-heading font-bold px-6 py-3 rounded-xl text-sm uppercase tracking-wide transition">
                    + Daftar Staf
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-10 max-w-3xl">
                <div class="hero-glass rounded-xl px-4 py-3">
                    <div class="hero-glass-label text-xs">Dokter Online</div>
                    <div class="font-heading font-bold text-lg">{{ $totalDokter }}</div>
                </div>
                <div class="hero-glass rounded-xl px-4 py-3">
                    <div class="hero-glass-label text-xs">EMS Active</div>
                    <div class="font-heading font-bold text-lg">Standby</div>
                </div>
                <div class="hero-glass rounded-xl px-4 py-3">
                    <div class="hero-glass-label text-xs">Bed Available</div>
                    <div class="font-heading font-bold text-lg">Ready</div>
                </div>
                <div class="hero-glass rounded-xl px-4 py-3">
                    <div class="hero-glass-label text-xs">Pharmacy Open</div>
                    <div class="font-heading font-bold text-lg">Open</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Wave divider --}}
    <div class="overflow-hidden">
        <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" class="block w-full" style="fill:#f9fafb">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,60 L0,60 Z"/>
        </svg>
    </div>
</section>

{{-- QUICK STATS --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 mb-16">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-center card-hover">
            <div class="text-3xl mb-2">👨‍⚕️</div>
            <div class="font-heading font-bold text-2xl text-gray-900">{{ $totalDokter }}</div>
            <div class="text-xs text-gray-500 font-medium mt-1">Tenaga Medis</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-center card-hover">
            <div class="text-3xl mb-2">💊</div>
            <div class="font-heading font-bold text-2xl text-gray-900">{{ count($medicines) }}</div>
            <div class="text-xs text-gray-500 font-medium mt-1">Jenis Obat</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-center card-hover">
            <div class="text-3xl mb-2">📅</div>
            <div class="font-heading font-bold text-2xl text-gray-900">{{ $totalJanji }}</div>
            <div class="text-xs text-gray-500 font-medium mt-1">Janji Terbuat</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-center card-hover">
            <div class="text-3xl mb-2">🏥</div>
            <div class="font-heading font-bold text-2xl text-gray-900">Aktif</div>
            <div class="text-xs text-gray-500 font-medium mt-1">Status</div>
        </div>
    </div>
</section>

{{-- MENU PUBLIK --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    <div class="mb-8">
        <div class="section-divider mb-3"></div>
        <h2 class="font-heading font-bold text-2xl text-gray-900">Layanan Kami</h2>
        <p class="text-gray-500 text-sm mt-1">Akses layanan yang tersedia untuk masyarakat umum</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @php
        $layanan = [
            ['icon'=>'📅','title'=>'Janji Dokter','desc'=>'Buat jadwal konsultasi dengan dokter pilihan Anda','url'=>'/janji','color'=>'bg-red-50','accent'=>'text-red-600'],
            ['icon'=>'💊','title'=>'Cek Obat','desc'=>'Lihat ketersediaan stok obat dan alat medis','url'=>'/obat','color'=>'bg-orange-50','accent'=>'text-orange-600'],
            ['icon'=>'🛒','title'=>'Pesan Obat','desc'=>'Ajukan pesanan obat dan kebutuhan medis melalui portal','url'=>'/pesan-obat','color'=>'bg-yellow-50','accent'=>'text-yellow-600'],
            ['icon'=>'👥','title'=>'Tim Medis','desc'=>'Kenali seluruh anggota tenaga medis kami','url'=>'/anggota','color'=>'bg-blue-50','accent'=>'text-blue-600'],
            ['icon'=>'🎖️','title'=>'Struktur Jabatan','desc'=>'Lihat jenjang pangkat dan struktur organisasi','url'=>'/struktur','color'=>'bg-purple-50','accent'=>'text-purple-600'],
            ['icon'=>'✍️','title'=>'Kesan & Pesan','desc'=>'Berikan masukan dan kesan untuk layanan kami','url'=>'/kesan-pesan','color'=>'bg-green-50','accent'=>'text-green-600'],
        ];
        @endphp
        @foreach($layanan as $item)
        <a href="{{ $item['url'] }}" class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover flex items-start gap-4">
            <div class="w-12 h-12 {{ $item['color'] }} rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                {{ $item['icon'] }}
            </div>
            <div>
                <div class="font-heading font-bold text-gray-900 text-sm mb-1">{{ $item['title'] }}</div>
                <div class="text-xs text-gray-500 leading-relaxed">{{ $item['desc'] }}</div>
            </div>
        </a>
        @endforeach
    </div>
</section>

{{-- DOKUMENTASI KEGIATAN --}}
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="section-divider mb-3"></div>
            <h2 class="font-heading font-bold text-2xl text-gray-900">Dokumentasi Kegiatan</h2>
            <p class="text-gray-500 text-sm mt-1">Rekam jejak aktivitas dan program HRMC</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($dokumentasi ?? [] as $dok)
            <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                @if($dok->foto)
                <img src="{{ asset('storage/'.$dok->foto) }}" alt="{{ $dok->judul }}" class="w-full h-44 object-cover">
                @else
                <div class="w-full h-44 bg-gray-100 flex items-center justify-center text-4xl">📷</div>
                @endif
                <div class="p-4">
                    <div class="text-xs text-gray-400 mb-1">{{ \Carbon\Carbon::parse($dok->tanggal)->format('d M Y') }}</div>
                    <div class="font-heading font-bold text-sm text-gray-900">{{ $dok->judul }}</div>
                    <div class="text-xs text-gray-500 mt-1 leading-relaxed">{{ Str::limit($dok->deskripsi, 80) }}</div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 text-gray-400">
                <div class="text-4xl mb-3">📷</div>
                <p class="text-sm">Belum ada dokumentasi kegiatan.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ANGGOTA TENAGA MEDIS --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="mb-8">
        <div class="section-divider mb-3"></div>
        <h2 class="font-heading font-bold text-2xl text-gray-900">Tim Medis Kami</h2>
        <p class="text-gray-500 text-sm mt-1">Kenali para profesional yang melayani Anda</p>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @forelse($anggota ?? [] as $member)
        <div class="bg-white rounded-2xl p-4 text-center shadow-sm border border-gray-100 card-hover">
            <div class="w-14 h-14 rounded-full mx-auto mb-3 flex items-center justify-center text-2xl font-bold text-white" style="background:#e74c3c">
                {{ strtoupper(substr($member->username, 0, 1)) }}
            </div>
            <div class="font-heading font-bold text-xs text-gray-900">{{ $member->username }}</div>
            <div class="mt-1">
                <span class="inline-block bg-red-50 text-red-600 text-xs font-semibold px-2 py-0.5 rounded-full">
                    {{ $member->pangkat ?? 'Staf' }}
                </span>
            </div>
        </div>
        @empty
        <div class="col-span-5 text-center py-12 text-gray-400">
            <div class="text-4xl mb-3">👥</div>
            <p class="text-sm">Data anggota belum tersedia.</p>
        </div>
        @endforelse
    </div>
    <div class="text-center mt-6">
        <a href="/anggota" class="btn-outline inline-flex px-6 py-2.5 rounded-xl text-sm font-semibold">
            Lihat Semua Anggota →
        </a>
    </div>
</section>

{{-- KESAN & PESAN TERBARU --}}
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex justify-between items-end">
            <div>
                <div class="section-divider mb-3"></div>
                <h2 class="font-heading font-bold text-2xl text-gray-900">Kesan & Pesan</h2>
                <p class="text-gray-500 text-sm mt-1">Apa kata masyarakat tentang kami</p>
            </div>
            <a href="/kesan-pesan" class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold hidden md:block">
                + Tulis Kesan
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @forelse($kesanPesan ?? [] as $kp)
            <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                <div class="text-yellow-400 text-sm mb-2">★★★★★</div>
                <p class="text-sm text-gray-700 leading-relaxed italic">"{{ Str::limit($kp->message, 120) }}"</p>
                <div class="mt-3 flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#e74c3c">
                        {{ strtoupper(substr($kp->name, 0, 1)) }}
                    </div>
                    <div class="text-xs font-semibold text-gray-600">{{ $kp->name }}</div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 text-gray-400">
                <div class="text-4xl mb-3">💬</div>
                <p class="text-sm">Belum ada kesan & pesan. Jadilah yang pertama!</p>
                <a href="/kesan-pesan" class="btn-primary inline-flex mt-4 px-5 py-2 rounded-lg text-sm font-semibold">
                    + Tulis Sekarang
                </a>
            </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
