<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - HRMC')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Montserrat', sans-serif; }
        
        .btn-primary {
            background: #e74c3c;
            color: white;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover {
            background: #c0392b;
            transform: translateY(-1px);
        }
        .btn-primary:disabled {
            background: #d0d0d0;
            cursor: not-allowed;
            transform: none;
        }

        .sidebar-link {
            position: relative;
            transition: color 0.2s, background 0.2s;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }
    </style>
</head>
<body class="bg-gray-50 antialiased">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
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

                <div class="flex items-center gap-4">
                    <div class="text-sm">
                        <div class="font-semibold text-gray-900">{{ auth()->user()->username }}</div>
                        <div class="text-gray-500 text-xs">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div>
                    </div>
                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-600 transition font-medium text-sm">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-3 mb-8 flex flex-wrap gap-2">
            <a href="/" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Public</a>
            <a href="/dashboard/medis/jadwal" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Duty</a>
            <a href="/dashboard/medis/handbook" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Handbook</a>
            <a href="/dashboard/medis/ujian" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Ujian</a>
            <a href="/dashboard/medis/profile" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Profile</a>
            @if(auth()->user()->role === 'apoteker')
            <a href="/dashboard/apoteker/orders" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Pesanan Obat</a>
            <a href="/dashboard/apoteker/inventory" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Inventory</a>
            <a href="/dashboard/apoteker/analytics" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Analytics</a>
            @endif
            @if(auth()->user()->role === 'petinggi')
            <a href="/dashboard/petinggi/staff" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Staff</a>
            <a href="/dashboard/petinggi/schedules" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Jadwal Staff</a>
            <a href="/dashboard/petinggi/public-content" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Konten Publik</a>
            @endif
        </div>
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-gray-200 mt-16 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} HAPPINESS ROLEPLAY MEDICAL CENTER. All Rights Reserved.
        </div>
    </footer>

</body>
</html>
