<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AnggotaDprd;
use App\Models\KehadiranRapat;
use App\Models\KegiatanMandiri;

class ProfilAnggotaController extends Controller
{
    public function index()
    {
        $anggota = AnggotaDprd::with(['komisi', 'skorKinerjaTerbaru'])->get();

        return view('public.profil-anggota.index', compact('anggota'));
    }

    public function show($id)
    {
        $anggota = AnggotaDprd::with([
            'komisi', 'skorKinerja', 'kehadiran.jadwalRapat',
            'kegiatanMandiri'
        ])->findOrFail($id);

        // Kehadiran stats
        $totalRapat = $anggota->kehadiran->count();
        $hadir = $anggota->kehadiran->where('status', 'Hadir')->count();
        $persenKehadiran = $totalRapat > 0 ? round(($hadir / $totalRapat) * 100, 1) : 0;

        // Kegiatan count
        $totalKegiatan = $anggota->kegiatanMandiri->count();

        // Skor terakhir
        $skorTerbaru = $anggota->skorKinerja->sortByDesc('periode')->first();

        // Statistik Komisi (bulan ini)
        $komisiPengaduan = \App\Models\Pengaduan::where('komisi_id', $anggota->komisi_id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
            
        $totalPengaduanKomisi = (clone $komisiPengaduan)->count();
        $pengaduanDitindaklanjuti = (clone $komisiPengaduan)->where('status', '!=', 'Diterima')->count();
        
        $persenTindakLanjutKomisi = $totalPengaduanKomisi > 0 
            ? round(($pengaduanDitindaklanjuti / $totalPengaduanKomisi) * 100, 1) 
            : 0;

        return view('public.profil-anggota.show', compact(
            'anggota', 'persenKehadiran', 'totalKegiatan', 'skorTerbaru', 'totalRapat', 'hadir',
            'totalPengaduanKomisi', 'persenTindakLanjutKomisi'
        ));
    }
}
