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

        $komisiId = $anggota->komisi_id;

        // Tentukan bidang kategori tugas per komisi
        $allowedCategories = [
            1 => ['Keamanan', 'Pelayanan Publik'],
            2 => ['Ekonomi'],
            3 => ['Infrastruktur', 'Lingkungan', 'Transportasi'],
            4 => ['Kesehatan', 'Pendidikan', 'Sosial'],
        ][$komisiId] ?? [];

        // Ambil data statistik mentah dari database
        $rawStats = Pengaduan::where('komisi_id', $komisiId)
            ->selectRaw('COALESCE(ai_kategori, "Lainnya") as topik, COUNT(*) as total')
            ->groupBy('topik')
            ->get()
            ->pluck('total', 'topik')
            ->toArray();

        // Bangun data statistik topik dengan memastikan semua bidang komisi tampil (walau 0)
        $topikStats = collect($allowedCategories)->map(function ($cat) use ($rawStats) {
            $count = $rawStats[$cat] ?? 0;
            
            // Gabungkan 'Lingkungan Hidup' ke 'Lingkungan'
            if ($cat === 'Lingkungan' && isset($rawStats['Lingkungan Hidup'])) {
                $count += $rawStats['Lingkungan Hidup'];
            }
            
            // Gabungkan 'Sosial & Kesejahteraan' ke 'Sosial'
            if ($cat === 'Sosial' && isset($rawStats['Sosial & Kesejahteraan'])) {
                $count += $rawStats['Sosial & Kesejahteraan'];
            }

            return [
                'topik' => $cat,
                'total' => $count,
            ];
        });

        // Ambil data urgensi dengan memastikan semua tingkat urgensi tampil (walau 0)
        $rawUrgensi = Pengaduan::where('komisi_id', $komisiId)
            ->selectRaw('COALESCE(ai_urgensi, "Normal") as urgensi, COUNT(*) as total')
            ->groupBy('urgensi')
            ->get()
            ->pluck('total', 'urgensi')
            ->toArray();

        $urgensiStats = collect(['Normal', 'Perlu Perhatian', 'Darurat'])->map(function ($urg) use ($rawUrgensi) {
            return [
                'urgensi' => $urg,
                'total' => $rawUrgensi[$urg] ?? 0,
            ];
        });

        return view('anggota.dashboard', compact('anggota', 'skorTerbaru', 'totalKegiatan', 'pengaduanKomisi', 'topikStats', 'urgensiStats'));
    }
}
