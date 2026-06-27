<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Appointment;
use App\Models\MedicineOrder;
use App\Models\GuestMessage;
use App\Models\Medicine;

class PetinggiController extends Controller
{
    public function dashboard()
    {
        $totalStaff = User::where('role', 'tenaga_medis')->count();
        $totalAppointments = Appointment::count();
        $totalOrders = MedicineOrder::count();
        
        return view('petinggi.dashboard', [
            'totalStaff' => $totalStaff,
            'totalAppointments' => $totalAppointments,
            'totalOrders' => $totalOrders,
        ]);
    }

    public function staff()
    {
        $staffs = User::where('role', '!=', 'publik')->paginate(15);
        return view('petinggi.staff', ['staffs' => $staffs]);
    }

    public function staffCreate()
    {
        return view('petinggi.staff-form');
    }

    public function staffStore(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role' => 'nullable|in:tenaga_medis,apoteker,petinggi',
            'pangkat' => 'nullable|string',
        ]);

        $validated['role'] = $validated['role'] ?? 'tenaga_medis';
        $validated['pangkat'] = $validated['pangkat'] ?? 'Trainee';
        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        return redirect('/dashboard/petinggi/staff')->with('success', 'Staff berhasil ditambahkan!');
    }

    public function schedules()
    {
        $staffs = User::whereIn('role', ['tenaga_medis', 'apoteker'])->orderBy('username')->get();
        $query = Schedule::with('user');

        if (request('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        if (request('periode') === 'harian' && request('tanggal')) {
            $query->whereDate('tanggal', request('tanggal'));
        } elseif (request('periode') === 'bulanan' && request('tanggal')) {
            $date = \Carbon\Carbon::parse(request('tanggal'));
            $query->whereBetween('tanggal', [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()]);
        } elseif (request('tanggal')) {
            $date = \Carbon\Carbon::parse(request('tanggal'));
            $query->whereBetween('tanggal', [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()]);
        }

        $schedules = $query->orderBy('tanggal', 'desc')->orderBy('jam_mulai')->paginate(20)->withQueryString();

        return view('petinggi.schedules', [
            'schedules' => $schedules,
            'staffs' => $staffs,
        ]);
    }

    public function scheduleStore(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'position' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,cancelled',
            'keterangan' => 'nullable|string',
        ]);

        Schedule::create($validated);

        return back()->with('success', 'Jam duty berhasil diinput.');
    }

    public function reports()
    {
        return view('petinggi.reports', [
            'appointments' => Appointment::count(),
            'orders' => MedicineOrder::count(),
            'messages' => GuestMessage::count(),
            'medicines' => Medicine::count(),
        ]);
    }

    public function publicContent()
    {
        return view('petinggi.public-content', [
            'blocks' => [
                ['name' => 'Hero Beranda', 'status' => 'Aktif', 'desc' => 'Branding utama, CTA, dan status rumah sakit.'],
                ['name' => 'Dokumentasi Kegiatan', 'status' => 'Aktif', 'desc' => 'Konten aktivitas HRMC untuk publik.'],
                ['name' => 'Layanan Publik', 'status' => 'Aktif', 'desc' => 'Janji dokter, obat, pesanan, anggota, dan kesan pesan.'],
            ],
        ]);
    }
}
