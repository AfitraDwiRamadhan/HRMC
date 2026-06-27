<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happiness Roleplay Medical Center</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Montserrat', sans-serif; }

        /* ===== HERO BACKGROUND ===== */
        .hero-bg {
            background:
                linear-gradient(to right, rgba(180,30,20,0.80) 0%, rgba(180,30,20,0.55) 50%, rgba(180,30,20,0.20) 100%),
                url('/images/hero-bg.jpg') center center / cover no-repeat;
        }

        .hero-badge {
            background: rgba(255,255,255,0.20);
            color: #ffffff;
        }

        .hero-glass {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.20);
            color: #ffffff;
        }

        .hero-glass-label {
            color: #fee2e2;
        }

        .hero-border-soft {
            border-color: rgba(255,255,255,0.50);
        }

        /* ===== JIKA BELUM ADA GAMBAR, FALLBACK KE GRADIENT MERAH ===== */
        .hero-bg-fallback {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 50%, #c0392b 100%);
        }

        /* ===== CARD HOVER ===== */
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.10);
        }

        /* ===== BUTTON ===== */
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

        /* ===== NAV LINK UNDERLINE EFFECT ===== */
        .nav-link {
            position: relative;
            transition: color 0.2s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 2px;
            background: #e74c3c;
            transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }
        .nav-link:hover { color: #e74c3c; }

        /* ===== SECTION DIVIDER ===== */
        .section-divider {
            width: 48px; height: 4px;
            background: #e74c3c;
            border-radius: 2px;
        }

        /* ===== ANIMASI ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeInUp 0.6s ease forwards;
        }
    </style>
</head>
<body class="bg-gray-50 antialiased">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">

                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="/" class="flex-shrink-0 flex items-center gap-2">
                        <div class="w-11 h-11 flex items-center justify-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo HRMC" class="w-full h-full object-contain">
                        </div>
                        <div class="leading-tight">
                            <span class="block font-bold text-gray-800 text-sm tracking-wider font-heading">HAPPINESS ROLEPLAY</span>
                            <span class="block text-xs font-semibold" style="color:#e74c3c">MEDICAL CENTER</span>
                        </div>
                    </a>
                </div>

                {{-- Nav Links (desktop) --}}
                <div class="hidden md:flex items-center gap-6">
                    <a href="/" class="nav-link text-sm font-medium text-gray-600">Beranda</a>
                    <a href="/anggota" class="nav-link text-sm font-medium text-gray-600">Tim Medis</a>
                    <a href="/dokumentasi" class="nav-link text-sm font-medium text-gray-600">Dokumentasi</a>
                    <a href="/obat" class="nav-link text-sm font-medium text-gray-600">Obat</a>
                    <a href="/kesan-pesan" class="nav-link text-sm font-medium text-gray-600">Kesan & Pesan</a>
                </div>

                {{-- CTA Buttons --}}
                <div class="flex items-center gap-3">
                    <a href="/janji" class="hidden lg:inline-flex px-4 py-2 rounded-md text-sm font-semibold bg-red-50 text-red-700 border border-red-100 hover:bg-red-100 transition">
                        Emergency Call
                    </a>
                    <a href="/daftar" class="btn-outline hidden md:inline-flex px-4 py-2 rounded-md text-sm font-medium">
                        + Pendaftaran
                    </a>
                    <a href="/login" class="btn-primary px-4 py-2 rounded-md text-sm font-medium inline-flex items-center gap-2">
                        🔑 Login Staf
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
    <footer class="bg-white border-t border-gray-200 mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#e74c3c">
                            <span class="text-white font-bold text-xs">H+</span>
                        </div>
                        <span class="font-heading font-bold text-gray-800 text-sm tracking-wider">HAPPINESS ROLEPLAY</span>
                    </div>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Melayani dengan hati, menyembuhkan dengan sempurna. Rumah sakit roleplay terpadu.
                    </p>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-gray-700 text-xs uppercase tracking-wider mb-3">Layanan</h4>
                    <ul class="space-y-1.5 text-xs text-gray-400">
                        <li><a href="/janji" class="hover:text-red-500 transition">Buat Janji Dokter</a></li>
                        <li><a href="/obat" class="hover:text-red-500 transition">Cek Ketersediaan Obat</a></li>
                        <li><a href="/pesan-obat" class="hover:text-red-500 transition">Pesan Obat</a></li>
                        <li><a href="/janji" class="hover:text-red-500 transition">Emergency Call</a></li>
                        <li><a href="/daftar" class="hover:text-red-500 transition">Pendaftaran Staf</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-gray-700 text-xs uppercase tracking-wider mb-3">Informasi</h4>
                    <ul class="space-y-1.5 text-xs text-gray-400">
                        <li><a href="/anggota" class="hover:text-red-500 transition">Tim Medis</a></li>
                        <li><a href="/dokumentasi" class="hover:text-red-500 transition">Dokumentasi Kegiatan</a></li>
                        <li><a href="/struktur" class="hover:text-red-500 transition">Struktur Jabatan</a></li>
                        <li><a href="/kesan-pesan" class="hover:text-red-500 transition">Kesan & Pesan</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-100 pt-5 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} HAPPINESS ROLEPLAY MEDICAL CENTER. All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>
