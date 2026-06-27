<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HRMC - Happiness Roleplay Medical Center')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Montserrat', sans-serif; }
        .hero-bg {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 50%, #c0392b 100%);
        }
        .nav-link {
            position: relative;
            transition: color 0.2s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #e74c3c;
            transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }
        .nav-link:hover { color: #e74c3c; }
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }
        .btn-primary {
            background: #e74c3c;
            color: white;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover {
            background: #c0392b;
            transform: translateY(-1px);
        }
        .btn-outline {
            border: 2px solid #e74c3c;
            color: #e74c3c;
            transition: all 0.2s;
        }
        .btn-outline:hover {
            background: #e74c3c;
            color: white;
        }
        .section-divider {
            width: 48px;
            height: 4px;
            background: #e74c3c;
            border-radius: 2px;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeInUp 0.6s ease forwards;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#e74c3c">
                        <span class="text-white text-lg font-bold font-heading">H+</span>
                    </div>
                    <div class="leading-tight">
                        <div class="font-heading font-800 text-gray-900 text-sm tracking-wider uppercase">Happiness</div>
                        <div class="text-xs font-semibold tracking-widest uppercase" style="color:#e74c3c">Medical Center</div>
                    </div>
                </a>

                {{-- Nav Links --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="/" class="nav-link text-sm font-medium text-gray-600">Beranda</a>
                    <a href="/anggota" class="nav-link text-sm font-medium text-gray-600">Tim Medis</a>
                    <a href="/dokumentasi" class="nav-link text-sm font-medium text-gray-600">Dokumentasi</a>
                    <a href="/obat" class="nav-link text-sm font-medium text-gray-600">Obat</a>
                    <a href="/kesan-pesan" class="nav-link text-sm font-medium text-gray-600">Kesan & Pesan</a>
                </div>

                {{-- CTA Buttons --}}
                <div class="flex items-center gap-3">
                    <a href="/daftar" class="btn-outline hidden md:inline-flex px-4 py-2 rounded-lg text-sm font-semibold">
                        + Pendaftaran
                    </a>
                    <a href="/login" class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Login Staf
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background:#e74c3c">
                            <span class="text-white font-bold font-heading text-sm">H+</span>
                        </div>
                        <div>
                            <div class="font-heading font-bold text-white text-sm tracking-wide uppercase">Happiness</div>
                            <div class="text-xs tracking-widest uppercase" style="color:#e74c3c">Medical Center</div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Melayani dengan hati, menyembuhkan dengan sempurna. Rumah sakit roleplay terpadu untuk komunitas kami.
                    </p>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider mb-4">Layanan Publik</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/janji" class="hover:text-white transition">Buat Janji Dokter</a></li>
                        <li><a href="/obat" class="hover:text-white transition">Cek Ketersediaan Obat</a></li>
                        <li><a href="/pesan-obat" class="hover:text-white transition">Pesan Obat Pusing</a></li>
                        <li><a href="/daftar" class="hover:text-white transition">Pendaftaran Staf</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider mb-4">Informasi</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/anggota" class="hover:text-white transition">Tim Medis</a></li>
                        <li><a href="/dokumentasi" class="hover:text-white transition">Dokumentasi Kegiatan</a></li>
                        <li><a href="/struktur" class="hover:text-white transition">Struktur Jabatan</a></li>
                        <li><a href="/kesan-pesan" class="hover:text-white transition">Kesan & Pesan</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Happiness Roleplay Medical Center &mdash; Kami Roleplay. All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>