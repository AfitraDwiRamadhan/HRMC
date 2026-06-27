<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    // =====================
    // PUBLIK
    // =====================
    public function index()
    {
        $medicines = \App\Models\Medicine::where('is_active', true)->limit(6)->get();
        $totalDokter = \App\Models\User::where('role', 'tenaga_medis')->count();
        $totalJanji = \App\Models\Appointment::count();
        $anggota = \App\Models\User::where('role', 'tenaga_medis')->limit(5)->get();
        $kesanPesan = \App\Models\GuestMessage::where('status', '!=', 'archived')
            ->latest()
            ->limit(3)
            ->get();
        $dokumentasi = collect($this->publicDocumentation())->take(3);
        
        return view('public.beranda', [
            'medicines' => $medicines,
            'totalDokter' => $totalDokter,
            'totalJanji' => $totalJanji,
            'anggota' => $anggota,
            'kesanPesan' => $kesanPesan,
            'dokumentasi' => $dokumentasi,
        ]);
    }

    public function obat()
    {
        $medicines = \App\Models\Medicine::where('is_active', true)->paginate(12);
        return view('public.obat', ['medicines' => $medicines]);
    }

    public function janjiForm()
    {
        return view('public.janji');
    }

    public function janjiStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'keluhan' => 'required|string',
            'tanggal_janji' => 'required|date_format:Y-m-d H:i',
        ]);

        $validated['status'] = 'pending';
        \App\Models\Appointment::create($validated);

        return back()->with('success', 'Janji berhasil dibuat! Tim kami akan segera menghubungi Anda.');
    }

    public function pesanObatForm()
    {
        $medicines = \App\Models\Medicine::where('is_active', true)->get();
        return view('public.pesan-obat', ['medicines' => $medicines]);
    }

    public function pesanObatStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'medicine_id' => 'required|exists:medicines,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $medicine = \App\Models\Medicine::find($validated['medicine_id']);
        $validated['total_price'] = $medicine->price * $validated['quantity'];
        $validated['status'] = 'pending';

        \App\Models\MedicineOrder::create($validated);

        return back()->with('success', 'Pesanan obat berhasil dikirim! Kami akan segera mengkonfirmasi pesanan Anda.');
    }

    public function kesanPesanPage()
    {
        $messages = \App\Models\GuestMessage::where('status', '!=', 'archived')->get();
        return view('public.kesan-pesan', ['messages' => $messages]);
    }

    public function kesanPesanStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        $validated['status'] = 'unread';
        \App\Models\GuestMessage::create($validated);

        return back()->with('success', 'Pesan terkirim! Terima kasih atas kesan dan saran Anda.');
    }

    public function anggota()
    {
        $rankGroups = ['Trainee', 'Perawat', 'Coass', 'Dokter Umum', 'Dokter Spesialis', 'Apoteker', 'Alumni'];
        $staffs = \App\Models\User::whereIn('role', ['tenaga_medis', 'apoteker', 'petinggi'])
            ->orderBy('username')
            ->get()
            ->sortBy(function ($staff) use ($rankGroups) {
                $rank = $staff->pangkat ?? 'Trainee';
                $index = array_search($rank, $rankGroups, true);
                return ($index === false ? 99 : $index).'_'.$staff->username;
            });

        return view('public.anggota', [
            'staffs' => $staffs,
            'rankGroups' => $rankGroups,
        ]);
    }

    public function dokumentasi()
    {
        return view('public.dokumentasi', [
            'dokumentasi' => collect($this->publicDocumentation()),
        ]);
    }

    public function struktur()
    {
        $ranks = [
            ['name' => 'Kepala Rumah Sakit', 'desc' => 'Petinggi utama yang mengatur arah operasional dan kebijakan HRMC.'],
            ['name' => 'Dokter Spesialis', 'desc' => 'Tenaga medis senior untuk tindakan lanjutan, konsultasi, dan supervisi lapangan.'],
            ['name' => 'Dokter Umum', 'desc' => 'Garda layanan medis harian, triase pasien, dan penanganan awal.'],
            ['name' => 'Perawat / EMS', 'desc' => 'Tim respons cepat untuk bantuan darurat, transport pasien, dan dukungan tindakan.'],
            ['name' => 'Apoteker', 'desc' => 'Pengelola stok obat, transaksi farmasi, dan pemenuhan pesanan publik.'],
            ['name' => 'Trainee', 'desc' => 'Anggota baru dalam masa pembelajaran SOP, duty, dan dasar pelayanan medis.'],
        ];

        return view('public.struktur', ['ranks' => $ranks]);
    }

    public function daftarForm()
    {
        return view('auth.register');
    }

    public function daftarStore(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:users|max:255',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:publik,tenaga_medis',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        \App\Models\User::create($validated);

        return back()->with('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
    }

    // =====================
    // AUTH
    // =====================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // =====================
    // DASHBOARD INTERNAL
    // =====================
    public function dashboard()
    {
        return view('medis.dashboard');
    }

    private function publicDocumentation(): array
    {
        return [
            (object) [
                'judul' => 'EMS Patrol & City Response',
                'tanggal' => now()->subDays(2),
                'deskripsi' => 'Dokumentasi kesiapan tim EMS HRMC dalam merespons panggilan darurat di area kota.',
                'foto' => null,
            ],
            (object) [
                'judul' => 'Medical Training Session',
                'tanggal' => now()->subDays(7),
                'deskripsi' => 'Sesi pelatihan SOP, triase, dan koordinasi tindakan untuk tenaga medis aktif.',
                'foto' => null,
            ],
            (object) [
                'judul' => 'Pharmacy Stock Audit',
                'tanggal' => now()->subDays(12),
                'deskripsi' => 'Pemeriksaan stok farmasi untuk menjaga ketersediaan obat dan alat medis publik.',
                'foto' => null,
            ],
        ];
    }
}
