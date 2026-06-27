<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Appointment;
use Carbon\Carbon;

class MedisController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $todaySchedules = Schedule::where('user_id', $user->id)
            ->where('tanggal', today())
            ->get();
        $pendingAppointments = Appointment::where('status', 'pending')->limit(5)->get();
        
        return view('medis.dashboard', [
            'user' => $user,
            'todaySchedules' => $todaySchedules,
            'pendingAppointments' => $pendingAppointments,
        ]);
    }

    public function jadwal()
    {
        $period = request('periode', 'mingguan');
        $date = Carbon::parse(request('tanggal', today()->toDateString()));

        $query = Schedule::where('user_id', auth()->id());

        match ($period) {
            'harian' => $query->whereDate('tanggal', $date),
            'bulanan' => $query->whereBetween('tanggal', [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()]),
            default => $query->whereBetween('tanggal', [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()]),
        };

        $schedules = $query->orderBy('tanggal')->orderBy('jam_mulai')->paginate(10)->withQueryString();
        $totalDutyMinutes = $schedules->getCollection()->sum(function ($schedule) {
            $start = Carbon::parse($schedule->jam_mulai);
            $end = Carbon::parse($schedule->jam_selesai);
            return max(0, $start->diffInMinutes($end));
        });

        return view('medis.jadwal', [
            'schedules' => $schedules,
            'period' => $period,
            'date' => $date,
            'totalDutyHours' => round($totalDutyMinutes / 60, 1),
        ]);
    }

    public function handbook()
    {
        $sections = [
            ['title' => 'Jenis Obat', 'items' => ['Analgesik untuk nyeri ringan', 'Antiseptik untuk luka luar', 'Antibiotik sesuai instruksi dokter', 'Obat darurat sesuai SOP EMS']],
            ['title' => 'Tindakan Darurat', 'items' => ['Amankan lokasi kejadian', 'Lakukan triase cepat', 'Stabilkan airway, breathing, circulation', 'Koordinasi transport ke rumah sakit']],
            ['title' => 'Penanganan Korban', 'items' => ['Identifikasi keluhan utama', 'Cek kesadaran dan tanda vital', 'Berikan tindakan sesuai prioritas', 'Catat kronologi dan tindakan medis']],
            ['title' => 'Obat dan Alat Medis', 'items' => ['Medkit', 'Bandage', 'Painkiller', 'Stretcher', 'Ambulance equipment']],
            ['title' => 'Tata Tertib', 'items' => ['Duty sesuai jadwal', 'Gunakan bahasa roleplay yang rapi', 'Ikuti komando petinggi medis', 'Dilarang menyalahgunakan item medis']],
            ['title' => 'Jabatan dan Jenjang Pangkat', 'items' => ['Trainee', 'Perawat', 'Coass', 'Dokter Umum', 'Dokter Spesialis', 'Apoteker', 'Alumni']],
            ['title' => 'Pra-Pasca Operasi', 'items' => ['Persiapan alat dan ruang tindakan', 'Briefing tim operasi', 'Observasi pasca tindakan', 'Dokumentasi hasil tindakan']],
        ];

        return view('medis.handbook', ['sections' => $sections]);
    }

    public function ujian()
    {
        $dutyHours = Schedule::where('user_id', auth()->id())->count() * 2;
        $targetHours = 12;

        return view('medis.ujian', [
            'dutyHours' => $dutyHours,
            'targetHours' => $targetHours,
            'eligible' => $dutyHours >= $targetHours,
        ]);
    }

    public function profile()
    {
        $user = auth()->user();
        $totalSchedules = Schedule::where('user_id', $user->id)->count();
        $publishedSchedules = Schedule::where('user_id', $user->id)->where('status', 'published')->count();

        return view('medis.profile', [
            'user' => $user,
            'totalSchedules' => $totalSchedules,
            'publishedSchedules' => $publishedSchedules,
        ]);
    }
}
