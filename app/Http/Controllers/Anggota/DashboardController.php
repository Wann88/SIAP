<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\AnggotaDprd;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $anggota = AnggotaDprd::where('user_id', $user->id)->with(['komisi', 'skorKinerjaTerbaru'])->first();

        if (!$anggota) {
            abort(404, 'Profil anggota tidak ditemukan.');
        }

        $skorTerbaru = $anggota->skorKinerjaTerbaru;
        $totalKegiatan = $anggota->kegiatanMandiri()->whereMonth('tanggal', now()->month)->count();

        $pengaduanKomisi = Pengaduan::where('komisi_id', $anggota->komisi_id)
            ->with('kategori')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('anggota.dashboard', compact('anggota', 'skorTerbaru', 'totalKegiatan', 'pengaduanKomisi'));
    }
}
