<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\TindakLanjut;
use App\Models\Disposisi;
use App\Models\KehadiranRapat;
use App\Models\KegiatanMandiri;
use App\Models\AnggotaDprd;
use App\Models\Komisi;
use App\Models\SkorKinerja;
use App\Models\JadwalRapat;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * LAP 1 — Pengaduan Masuk per Periode
     */
    public function pengaduanMasuk(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $komisi = $request->input('komisi');
        $kecamatan = $request->input('kecamatan');

        $query = Pengaduan::with('kategori', 'komisi')
            ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()]);
        if ($komisi) $query->where('komisi_id', $komisi);
        if ($kecamatan) $query->where('kecamatan', $kecamatan);

        $data = $query->orderByDesc('created_at')->get();

        // Stats
        $perHari = $data->groupBy(fn($p) => Carbon::parse($p->created_at)->format('Y-m-d'))
            ->map->count()->sortKeys();
        $perKategori = $data->groupBy(fn($p) => $p->ai_kategori ?? 'Belum Klasifikasi')->map->count();
        $perStatus = $data->groupBy('status')->map->count();

        $komisiList = Komisi::all();
        $kecamatanList = Pengaduan::distinct()->pluck('kecamatan')->filter()->sort();

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.pengaduan-masuk', compact('data', 'dari', 'sampai'));
            return $pdf->download("laporan-pengaduan-masuk-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport($data, [
                'No. Tiket', 'Pelapor', 'Judul', 'Kategori', 'Urgensi', 'Status', 'Tanggal'
            ], fn($p) => [
                $p->ticket_number, $p->nama_pelapor, $p->judul, $p->ai_kategori, $p->ai_urgensi, $p->status, $p->created_at->format('d/m/Y')
            ]), "laporan-pengaduan-masuk-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.pengaduan-masuk', compact('data', 'dari', 'sampai', 'perHari', 'perKategori', 'perStatus', 'komisiList', 'kecamatanList', 'komisi', 'kecamatan'));
    }

    /**
     * LAP 2 — Klasifikasi per Topik (AI)
     */
    public function klasifikasiTopik(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $komisi = $request->input('komisi');

        $query = Pengaduan::with('komisi')
            ->whereNotNull('ai_kategori')
            ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()]);
        if ($komisi) $query->where('komisi_id', $komisi);

        $data = $query->get();
        $perTopik = $data->groupBy('ai_kategori')->map(function ($items, $key) {
            return [
                'count' => $items->count(),
                'avg_confidence' => round($items->avg('ai_confidence') * 100, 1),
            ];
        })->sortByDesc('count');

        $komisiList = Komisi::all();

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.klasifikasi-topik', compact('data', 'perTopik', 'dari', 'sampai'));
            return $pdf->download("laporan-klasifikasi-topik-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport($data, [
                'No. Tiket', 'Judul', 'Topik AI', 'Confidence %', 'Tanggal'
            ], fn($p) => [
                $p->ticket_number, $p->judul, $p->ai_kategori, round(($p->ai_confidence ?? 0) * 100).'%', $p->created_at->format('d/m/Y')
            ]), "laporan-klasifikasi-topik-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.klasifikasi-topik', compact('data', 'perTopik', 'dari', 'sampai', 'komisiList', 'komisi'));
    }

    /**
     * LAP 3 — Sentimen Pengaduan (AI)
     */
    public function sentimenPengaduan(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $urgensi = $request->input('urgensi');

        $query = Pengaduan::with('komisi')
            ->whereNotNull('ai_sentimen')
            ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()]);
        if ($urgensi) $query->where('ai_urgensi', $urgensi);

        $data = $query->get();
        $perSentimen = $data->groupBy('ai_sentimen')->map->count();
        $perUrgensi = $data->groupBy('ai_urgensi')->map->count();
        $sentimenPerTopik = $data->groupBy('ai_kategori')->map(fn($g) => $g->groupBy('ai_sentimen')->map->count());

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.sentimen', compact('data', 'perSentimen', 'perUrgensi', 'dari', 'sampai'));
            return $pdf->download("laporan-sentimen-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport($data, [
                'No. Tiket', 'Judul', 'Kategori', 'Sentimen', 'Urgensi', 'Tanggal'
            ], fn($p) => [
                $p->ticket_number, $p->judul, $p->ai_kategori, $p->ai_sentimen, $p->ai_urgensi, $p->created_at->format('d/m/Y')
            ]), "laporan-sentimen-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.sentimen', compact('data', 'perSentimen', 'perUrgensi', 'sentimenPerTopik', 'dari', 'sampai', 'urgensi'));
    }

    /**
     * LAP 4 — Status & Tindak Lanjut
     */
    public function statusTindakLanjut(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $status = $request->input('status');
        $komisi = $request->input('komisi');

        $query = Pengaduan::with(['tindakLanjut.user', 'komisi', 'kategori'])
            ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()]);
        if ($status) $query->where('status', $status);
        if ($komisi) $query->where('komisi_id', $komisi);

        $data = $query->orderByDesc('created_at')->get();
        $perStatus = $data->groupBy('status')->map->count();
        $avgWaktuRespon = TindakLanjut::whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
            ->selectRaw('AVG(DATEDIFF(tindak_lanjut.created_at, (SELECT pengaduan.created_at FROM pengaduan WHERE pengaduan.id = tindak_lanjut.pengaduan_id))) as avg_hari')
            ->value('avg_hari');

        $komisiList = Komisi::all();

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.status-tindak-lanjut', compact('data', 'perStatus', 'dari', 'sampai'));
            return $pdf->download("laporan-status-tindaklanjut-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport($data, [
                'No. Tiket', 'Judul', 'Status', 'Komisi', 'Tindak Lanjut', 'Tanggal'
            ], fn($p) => [
                $p->ticket_number, $p->judul, $p->status, $p->komisi->nama ?? '-', $p->tindakLanjut->last()->catatan ?? '-', $p->created_at->format('d/m/Y')
            ]), "laporan-status-tindaklanjut-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.status-tindak-lanjut', compact('data', 'perStatus', 'avgWaktuRespon', 'dari', 'sampai', 'komisiList', 'status', 'komisi'));
    }

    /**
     * LAP 5 — Disposisi per Komisi
     */
    public function disposisiKomisi(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $komisiAsal = $request->input('komisi_asal');
        $komisiTujuan = $request->input('komisi_tujuan');

        $query = Disposisi::with(['pengaduan', 'komisiAsal', 'komisiTujuan', 'user'])
            ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()]);
        if ($komisiAsal) $query->where('komisi_asal_id', $komisiAsal);
        if ($komisiTujuan) $query->where('komisi_tujuan_id', $komisiTujuan);

        $data = $query->orderByDesc('created_at')->get();
        $perKomisiTujuan = $data->groupBy(fn($d) => $d->komisiTujuan->nama ?? '-')->map->count()->sortByDesc(fn($v) => $v);

        $komisiList = Komisi::all();

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.disposisi', compact('data', 'perKomisiTujuan', 'dari', 'sampai'));
            return $pdf->download("laporan-disposisi-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport($data, [
                'No. Tiket', 'Komisi Asal', 'Komisi Tujuan', 'Alasan', 'Oleh', 'Tanggal'
            ], fn($d) => [
                $d->pengaduan->ticket_number ?? '-', $d->komisiAsal->nama ?? '-', $d->komisiTujuan->nama ?? '-', $d->alasan, $d->user->name ?? '-', $d->created_at->format('d/m/Y')
            ]), "laporan-disposisi-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.disposisi', compact('data', 'perKomisiTujuan', 'dari', 'sampai', 'komisiList', 'komisiAsal', 'komisiTujuan'));
    }

    /**
     * LAP 6 — Kehadiran Rapat per Anggota
     */
    public function kehadiranRapat(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $komisi = $request->input('komisi');

        $anggotaQuery = AnggotaDprd::with('komisi', 'user');
        if ($komisi) $anggotaQuery->where('komisi_id', $komisi);
        $anggotaList = $anggotaQuery->get();

        $data = [];
        foreach ($anggotaList as $a) {
            $kehadiranQuery = KehadiranRapat::where('anggota_dprd_id', $a->id)
                ->whereHas('jadwalRapat', fn($q) => $q->whereBetween('tanggal', [$dari, $sampai]));
            $total = $kehadiranQuery->count();
            $hadir = (clone $kehadiranQuery)->where('status', 'Hadir')->count();
            $izin = (clone $kehadiranQuery)->where('status', 'Izin')->count();
            $tidakHadir = (clone $kehadiranQuery)->where('status', 'Tidak Hadir')->count();

            $data[] = [
                'nama' => $a->user->name ?? '-',
                'komisi' => $a->komisi->nama ?? '-',
                'total' => $total,
                'hadir' => $hadir,
                'izin' => $izin,
                'tidak_hadir' => $tidakHadir,
                'persen' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0,
            ];
        }

        usort($data, fn($a, $b) => $b['persen'] <=> $a['persen']);
        $komisiList = Komisi::all();

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.kehadiran', compact('data', 'dari', 'sampai'));
            return $pdf->download("laporan-kehadiran-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport(collect($data), [
                'Nama Anggota', 'Komisi', 'Total Rapat', 'Hadir', 'Izin', 'Tidak Hadir', 'Persentase'
            ], fn($d) => [
                $d['nama'], $d['komisi'], $d['total'], $d['hadir'], $d['izin'], $d['tidak_hadir'], $d['persen'].'%'
            ]), "laporan-kehadiran-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.kehadiran', compact('data', 'dari', 'sampai', 'komisiList', 'komisi'));
    }

    /**
     * LAP 7 — Kegiatan Mandiri per Anggota
     */
    public function kegiatanMandiri(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $jenis = $request->input('jenis');
        $komisi = $request->input('komisi');

        $query = KegiatanMandiri::with('anggotaDprd.user', 'anggotaDprd.komisi')
            ->whereBetween('tanggal', [$dari, $sampai]);
        if ($jenis) $query->where('jenis', $jenis);
        if ($komisi) $query->whereHas('anggotaDprd', fn($q) => $q->where('komisi_id', $komisi));

        $data = $query->orderByDesc('tanggal')->get();
        $perJenis = $data->groupBy('jenis')->map->count();
        $perAnggota = $data->groupBy(fn($k) => $k->anggotaDprd->user->name ?? '-')->map->count()->sortByDesc(fn($v) => $v);

        $komisiList = Komisi::all();

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.kegiatan', compact('data', 'perJenis', 'dari', 'sampai'));
            return $pdf->download("laporan-kegiatan-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport($data, [
                'Tanggal', 'Nama Anggota', 'Komisi', 'Jenis', 'Lokasi', 'Deskripsi'
            ], fn($k) => [
                Carbon::parse($k->tanggal)->format('d/m/Y'), $k->anggotaDprd->user->name ?? '-', $k->anggotaDprd->komisi->nama ?? '-', $k->jenis, $k->lokasi, $k->deskripsi
            ]), "laporan-kegiatan-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.kegiatan', compact('data', 'perJenis', 'perAnggota', 'dari', 'sampai', 'komisiList', 'komisi', 'jenis'));
    }

    /**
     * LAP 8 — Rekapitulasi Kinerja per Komisi
     */
    public function kinerjaPerkKomisi(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));
        $komisi = $request->input('komisi');

        $komisiList = Komisi::all();
        $data = [];

        $targetKomisi = $komisi ? Komisi::where('id', $komisi)->get() : $komisiList;
        foreach ($targetKomisi as $k) {
            $anggota = AnggotaDprd::where('komisi_id', $k->id)->get();
            $skorList = SkorKinerja::whereIn('anggota_dprd_id', $anggota->pluck('id'))
                ->where('periode', $periode)->get();

            $totalPengaduan = Pengaduan::where('komisi_id', $k->id)->count();
            $totalKegiatan = KegiatanMandiri::whereIn('anggota_dprd_id', $anggota->pluck('id'))->count();

            $data[] = [
                'komisi' => $k->nama,
                'jumlah_anggota' => $anggota->count(),
                'rata_kehadiran' => $skorList->count() > 0 ? round($skorList->avg('kehadiran_persen'), 1) : 0,
                'total_kegiatan' => $totalKegiatan,
                'total_pengaduan' => $totalPengaduan,
                'rata_skor' => $skorList->count() > 0 ? round($skorList->avg('skor_total'), 1) : 0,
            ];
        }

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.kinerja-komisi', compact('data', 'periode'));
            return $pdf->download("laporan-kinerja-komisi-{$periode}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport(collect($data), [
                'Komisi', 'Jumlah Anggota', 'Avg Kehadiran', 'Total Kegiatan', 'Total Pengaduan', 'Avg Skor AI'
            ], fn($d) => [
                $d['komisi'], $d['jumlah_anggota'], $d['rata_kehadiran'].'%', $d['total_kegiatan'], $d['total_pengaduan'], $d['rata_skor']
            ]), "laporan-kinerja-komisi-{$periode}.xlsx");
        }

        return view('laporan.kinerja-komisi', compact('data', 'periode', 'komisiList', 'komisi'));
    }

    /**
     * LAP 9 — Respons Rate per Anggota
     */
    public function responsRate(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $komisi = $request->input('komisi');

        $anggotaQuery = AnggotaDprd::with('komisi', 'user');
        if ($komisi) $anggotaQuery->where('komisi_id', $komisi);
        $anggotaList = $anggotaQuery->get();

        $data = [];
        foreach ($anggotaList as $a) {
            $komisiId = $a->komisi_id;
            $totalPengaduan = Pengaduan::where('komisi_id', $komisiId)
                ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
                ->count();
            $ditindaklanjuti = Pengaduan::where('komisi_id', $komisiId)
                ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
                ->whereIn('status', ['Diproses', 'Selesai'])
                ->count();
            $selesai = Pengaduan::where('komisi_id', $komisiId)
                ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
                ->where('status', 'Selesai')
                ->count();

            $data[] = [
                'nama' => $a->user->name ?? '-',
                'komisi' => $a->komisi->nama ?? '-',
                'total_pengaduan' => $totalPengaduan,
                'ditindaklanjuti' => $ditindaklanjuti,
                'selesai' => $selesai,
                'respons_rate' => $totalPengaduan > 0 ? round(($ditindaklanjuti / $totalPengaduan) * 100, 1) : 0,
                'selesai_rate' => $totalPengaduan > 0 ? round(($selesai / $totalPengaduan) * 100, 1) : 0,
            ];
        }

        usort($data, fn($a, $b) => $b['respons_rate'] <=> $a['respons_rate']);
        $komisiList = Komisi::all();

        if ($request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf.respons-rate', compact('data', 'dari', 'sampai'));
            return $pdf->download("laporan-respons-rate-{$dari}-{$sampai}.pdf");
        }

        if ($request->input('export') === 'excel') {
            return Excel::download(new ReportExport(collect($data), [
                'Nama Anggota', 'Komisi', 'Total Pengaduan', 'Ditindaklanjuti', 'Selesai', 'Respons Rate', 'Selesai Rate'
            ], fn($d) => [
                $d['nama'], $d['komisi'], $d['total_pengaduan'], $d['ditindaklanjuti'], $d['selesai'], $d['respons_rate'].'%', $d['selesai_rate'].'%'
            ]), "laporan-respons-rate-{$dari}-{$sampai}.xlsx");
        }

        return view('laporan.respons-rate', compact('data', 'dari', 'sampai', 'komisiList', 'komisi'));
    }
}
