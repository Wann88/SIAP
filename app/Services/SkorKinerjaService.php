<?php

namespace App\Services;

use App\Models\AnggotaDprd;
use App\Models\KehadiranRapat;
use App\Models\KegiatanMandiri;
use App\Models\Pengaduan;
use App\Models\SkorKinerja;
use App\Models\TindakLanjut;

class SkorKinerjaService
{
    /**
     * Hitung dan simpan skor kinerja untuk semua anggota DPRD.
     * Formula:
     *   - Kehadiran rapat (40%): persentase hadir dari total rapat
     *   - Kegiatan mandiri (30%): jumlah kegiatan (max 10 = 100%)
     *   - Respons rate (30%): persentase pengaduan komisi yang ditindaklanjuti
     *
     * @param string $periode Format: YYYY-MM
     */
    public static function hitungSemua(string $periode = null): array
    {
        $periode = $periode ?? now()->format('Y-m');
        [$year, $month] = explode('-', $periode);

        $results = [];
        $anggotaAll = AnggotaDprd::with('komisi')->get();

        foreach ($anggotaAll as $anggota) {
            // 1) Kehadiran rapat (40%)
            $totalRapat = KehadiranRapat::where('anggota_dprd_id', $anggota->id)
                ->whereHas('jadwalRapat', fn($q) => $q->whereMonth('tanggal', $month)->whereYear('tanggal', $year))
                ->count();
            $hadir = KehadiranRapat::where('anggota_dprd_id', $anggota->id)
                ->where('status', 'Hadir')
                ->whereHas('jadwalRapat', fn($q) => $q->whereMonth('tanggal', $month)->whereYear('tanggal', $year))
                ->count();
            $kehadiranPersen = $totalRapat > 0 ? ($hadir / $totalRapat) * 100 : 0;

            // 2) Kegiatan mandiri (30%)
            $kegiatanCount = KegiatanMandiri::where('anggota_dprd_id', $anggota->id)
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->count();

            // 3) Respons rate (30%) — pengaduan komisi yang sudah ditindaklanjuti
            $komisiId = $anggota->komisi_id;
            $totalPengaduan = Pengaduan::where('komisi_id', $komisiId)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->count();
            $ditindaklanjuti = Pengaduan::where('komisi_id', $komisiId)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->whereIn('status', ['Diproses', 'Selesai'])
                ->count();
            $responsRate = $totalPengaduan > 0 ? ($ditindaklanjuti / $totalPengaduan) * 100 : 0;

            // Total score
            $skorKehadiran = $kehadiranPersen * 0.4;
            $skorKegiatan = min($kegiatanCount * 10, 100) * 0.3; // max 10 kegiatan = 100%
            $skorRespons = $responsRate * 0.3;
            $skorTotal = $skorKehadiran + $skorKegiatan + $skorRespons;

            $skor = SkorKinerja::updateOrCreate(
                ['anggota_dprd_id' => $anggota->id, 'periode' => $periode],
                [
                    'kehadiran_persen' => round($kehadiranPersen, 2),
                    'kegiatan_count' => $kegiatanCount,
                    'respons_rate' => round($responsRate, 2),
                    'skor_total' => round($skorTotal, 2),
                ]
            );

            $results[] = [
                'anggota' => $anggota->nama,
                'skor_total' => $skor->skor_total,
            ];
        }

        return $results;
    }
}
