@extends('layouts.guest')
@section('title', $anggota->nama)

@section('content')
<div class="page-hero">
    <h2>{{ $anggota->nama }}</h2>
    <p>{{ $anggota->fraksi }} — {{ $anggota->komisi?->nama ?? '-' }}</p>
</div>

<div class="container" style="max-width: 900px;">
    {{-- Komisi Stats Highlight --}}
    @if($anggota->komisi)
    <div style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border: 1px solid #bfdbfe; border-radius: 12px; padding: 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 1rem;">
        <div style="font-size: 2rem;">📊</div>
        <div>
            <h4 style="font-size: 0.95rem; font-weight: 700; color: #1e3a8a; margin-bottom: 0.25rem;">Statistik {{ $anggota->komisi->nama }} Bulan Ini</h4>
            <p style="font-size: 0.85rem; color: #1e40af; margin: 0;">
                Menerima <strong style="font-size: 1.1rem; color: #1d4ed8;">{{ $totalPengaduanKomisi }}</strong> pengaduan baru, dengan tingkat tindak lanjut mencapai <strong style="font-size: 1.1rem; color: #1d4ed8;">{{ $persenTindakLanjutKomisi }}%</strong>.
            </p>
        </div>
    </div>
    @endif

    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">🏛️</div>
            <div class="stat-info">
                <h3>{{ $persenKehadiran }}%</h3>
                <p>Kehadiran Rapat ({{ $hadir }}/{{ $totalRapat }})</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">📋</div>
            <div class="stat-info">
                <h3>{{ $totalKegiatan }}</h3>
                <p>Kegiatan Mandiri</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">⭐</div>
            <div class="stat-info">
                <h3>{{ $skorTerbaru ? number_format($skorTerbaru->skor_total, 1) : '-' }}</h3>
                <p>Skor Kinerja</p>
            </div>
        </div>
    </div>

    @if($skorTerbaru)
    <div class="card">
        <h3 class="card-title" style="margin-bottom: 1rem;">📊 Breakdown Skor Kinerja</h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
            <div style="text-align: center; padding: 1rem; background: #eff6ff; border-radius: 12px;">
                <div style="font-size: 1.25rem; font-weight: 800; color: #2563eb;">{{ number_format($skorTerbaru->kehadiran_persen, 1) }}%</div>
                <div style="font-size: 0.75rem; color: #64748b;">Kehadiran (40%)</div>
            </div>
            <div style="text-align: center; padding: 1rem; background: #f0fdf4; border-radius: 12px;">
                <div style="font-size: 1.25rem; font-weight: 800; color: #16a34a;">{{ $skorTerbaru->kegiatan_count }}</div>
                <div style="font-size: 0.75rem; color: #64748b;">Kegiatan (30%)</div>
            </div>
            <div style="text-align: center; padding: 1rem; background: #faf5ff; border-radius: 12px;">
                <div style="font-size: 1.25rem; font-weight: 800; color: #9333ea;">{{ number_format($skorTerbaru->respons_rate, 1) }}%</div>
                <div style="font-size: 0.75rem; color: #64748b;">Respons Rate (30%)</div>
            </div>
        </div>
    </div>
    @endif

    {{-- Kegiatan Terbaru --}}
    @if($anggota->kegiatanMandiri->count() > 0)
    <div class="card">
        <h3 class="card-title" style="margin-bottom: 1rem;">📝 Kegiatan Mandiri Terbaru</h3>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Tanggal</th><th>Jenis</th><th>Lokasi</th><th>Deskripsi</th></tr></thead>
                <tbody>
                    @foreach($anggota->kegiatanMandiri->sortByDesc('tanggal')->take(5) as $k)
                    <tr>
                        <td>{{ $k->tanggal->format('d M Y') }}</td>
                        <td><span class="badge badge-blue">{{ $k->jenis }}</span></td>
                        <td>{{ $k->lokasi }}</td>
                        <td>{{ Str::limit($k->deskripsi, 60) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <a href="{{ route('profil-anggota.index') }}" class="btn btn-outline" style="margin-top: 1rem;">← Kembali ke Daftar Anggota</a>
</div>
@endsection
