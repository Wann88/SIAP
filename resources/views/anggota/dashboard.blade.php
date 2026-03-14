@extends('layouts.admin')
@section('title', 'Dashboard Anggota')

@section('content')
@if($anggota)
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">⭐</div>
        <div class="stat-info">
            <h3 data-countup="{{ $skorTerbaru ? $skorTerbaru->skor_total : 0 }}" data-decimals="1" data-duration="2.5">0</h3>
            <p>Skor Kinerja Bulan Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">🏛️</div>
        <div class="stat-info">
            <h3 data-countup="{{ $skorTerbaru ? $skorTerbaru->kehadiran_persen : 0 }}" data-suffix="%">0</h3>
            <p>Kehadiran Rapat</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📋</div>
        <div class="stat-info">
            <h3 data-countup="{{ $totalKegiatan }}">0</h3>
            <p>Kegiatan Bulan Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">📨</div>
        <div class="stat-info">
            <h3 data-countup="{{ $skorTerbaru ? $skorTerbaru->respons_rate : 0 }}" data-suffix="%">0</h3>
            <p>Respons Rate</p>
        </div>
    </div>
</div>

@if($skorTerbaru)
<div class="card">
    <h3 class="card-title" style="margin-bottom: 1rem;">📊 Breakdown Skor Kinerja</h3>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
        <div style="text-align: center; padding: 1.5rem; background: #eff6ff; border-radius: 14px;">
            <div style="font-size: 2rem; font-weight: 800; color: #2563eb;" data-countup="{{ $skorTerbaru->kehadiran_persen }}" data-suffix="%">0</div>
            <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">Kehadiran (bobot 40%)</div>
            <div style="font-size: 1rem; font-weight: 700; color: #1e40af; margin-top: 0.25rem;">{{ number_format($skorTerbaru->kehadiran_persen * 0.4, 1) }} poin</div>
        </div>
        <div style="text-align: center; padding: 1.5rem; background: #f0fdf4; border-radius: 14px;">
            <div style="font-size: 2rem; font-weight: 800; color: #16a34a;" data-countup="{{ $skorTerbaru->kegiatan_count }}">0</div>
            <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">Kegiatan (bobot 30%)</div>
            <div style="font-size: 1rem; font-weight: 700; color: #15803d; margin-top: 0.25rem;">{{ number_format(min($skorTerbaru->kegiatan_count * 10, 100) * 0.3, 1) }} poin</div>
        </div>
        <div style="text-align: center; padding: 1.5rem; background: #faf5ff; border-radius: 14px;">
            <div style="font-size: 2rem; font-weight: 800; color: #9333ea;" data-countup="{{ $skorTerbaru->respons_rate }}" data-suffix="%">0</div>
            <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">Respons Rate (bobot 30%)</div>
            <div style="font-size: 1rem; font-weight: 700; color: #6b21a8; margin-top: 0.25rem;">{{ number_format($skorTerbaru->respons_rate * 0.3, 1) }} poin</div>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📨 Pengaduan Terbaru — {{ $anggota->komisi?->nama }}</h3>
    </div>
    <table>
        <thead><tr><th>Tiket</th><th>Judul</th><th>Kategori</th><th>Urgensi</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @forelse($pengaduanKomisi as $p)
            <tr>
                <td style="color: #2563eb; font-weight: 600;">{{ $p->ticket_number }}</td>
                <td>{{ Str::limit($p->judul, 35) }}</td>
                <td>{{ $p->ai_kategori ?? '-' }}</td>
                <td><span class="badge {{ match($p->ai_urgensi) { 'Darurat' => 'badge-red', 'Perlu Perhatian' => 'badge-yellow', default => 'badge-green' } }}">{{ $p->ai_urgensi }}</span></td>
                <td><span class="badge {{ match($p->status) { 'Selesai' => 'badge-green', 'Ditolak' => 'badge-red', default => 'badge-blue' } }}">{{ $p->status }}</span></td>
                <td>{{ $p->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align: center; color: #94a3b8; padding: 2rem;">Tidak ada pengaduan untuk komisi Anda.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif
@endsection
