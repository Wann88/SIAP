<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\AnggotaDprd;
use App\Models\Berita;
use App\Models\KategoriPengaduan;
use App\Models\SkorKinerja;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index()
    {
        // Statistik pengaduan
        $totalPengaduan = Pengaduan::count();
        $pengaduanSelesai = Pengaduan::where('status', 'Selesai')->count();
        $persenTindakLanjut = $totalPengaduan > 0
            ? round(($pengaduanSelesai / $totalPengaduan) * 100, 1)
            : 0;

        // Tren harian (90 hari terakhir) — untuk filter 7H/1B/3B di frontend
        $trenHarian = Pengaduan::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(90))
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get();

        // Topik terbanyak
        $topikTerbanyak = Pengaduan::select('ai_kategori', DB::raw('COUNT(*) as total'))
            ->whereNotNull('ai_kategori')
            ->groupBy('ai_kategori')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Top anggota by skor kinerja
        $topAnggota = AnggotaDprd::with(['komisi', 'skorKinerjaTerbaru'])
            ->whereHas('skorKinerja')
            ->get()
            ->sortByDesc(fn($a) => $a->skorKinerjaTerbaru?->skor_total ?? 0)
            ->take(5);

        // Pengaduan per status
        $pengaduanPerStatus = Pengaduan::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        // Pengaduan per kecamatan dengan detail lengkap (untuk peta Leaflet interaktif)
        $allPengaduan = Pengaduan::whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->get();

        $pengaduanPerKecamatan = $allPengaduan->groupBy('kecamatan')->map(function ($items, $kecamatan) {
            $total = $items->count();

            // Status counts
            $statusCounts = $items->groupBy('status')->map->count();

            // Category counts
            $categoryCounts = $items->groupBy(fn($item) => $item->ai_kategori ?: 'Lainnya')->map->count();

            // Recent 3 complaints
            $recent = $items->sortByDesc('created_at')->take(3)->map(function ($item) {
                return [
                    'ticket_number' => $item->ticket_number,
                    'judul' => strlen($item->judul) > 65 ? substr($item->judul, 0, 62) . '...' : $item->judul,
                    'status' => $item->status,
                    'tanggal' => $item->created_at->format('d M Y'),
                ];
            })->values();

            return [
                'kecamatan' => $kecamatan,
                'total' => $total,
                'status_counts' => $statusCounts,
                'category_counts' => $categoryCounts,
                'recent_complaints' => $recent,
            ];
        })->values();

        return view('public.beranda', compact(
            'totalPengaduan', 'pengaduanSelesai', 'persenTindakLanjut',
            'trenHarian', 'topikTerbanyak', 'topAnggota',
            'pengaduanPerStatus', 'pengaduanPerKecamatan'
        ));
    }
}
