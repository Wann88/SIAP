<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\JadwalRapat;

class KalenderController extends Controller
{
    public function index()
    {
        $jadwal = JadwalRapat::with('komisi')
            ->where('tanggal', '>=', now()->startOfMonth()->subMonths(1))
            ->orderBy('tanggal')
            ->get();

        $upcoming = JadwalRapat::with('komisi')
            ->where('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->limit(10)
            ->get();

        return view('public.kalender', compact('jadwal', 'upcoming'));
    }
}
