@extends('layouts.guest')
@section('title', 'Tracking Pengaduan')

@section('content')
<div class="page-hero">
    <h2>🔍 Tracking Pengaduan</h2>
    <p>Cek status pengaduan Anda menggunakan Nomor Tiket atau NIK</p>
</div>

<div class="container" style="max-width: 700px;">
    <div class="card">
        <form action="{{ route('pengaduan.track-result') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Masukkan Nomor Tiket atau NIK</label>
                <div style="display: flex; gap: 0.75rem;">
                    <input type="text" name="search" class="form-input" placeholder="Contoh: SIAP-20260314-0001 atau NIK 16 digit" value="{{ old('search') }}" required>
                    <button type="submit" class="btn btn-primary" style="white-space: nowrap;">🔍 Cari</button>
                </div>
            </div>
        </form>
    </div>

    @if(isset($pengaduan))
    <div class="card" style="margin-top: 1rem;">
        <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">📋 Detail Pengaduan</h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <p style="font-size: 0.8rem; color: #64748b;">Nomor Tiket</p>
                <p style="font-weight: 700; color: #2563eb;">{{ $pengaduan->ticket_number }}</p>
            </div>
            <div>
                <p style="font-size: 0.8rem; color: #64748b;">Status</p>
                <span class="badge {{ match($pengaduan->status) { 'Diterima' => 'badge-blue', 'Diverifikasi' => 'badge-yellow', 'Didisposisi' => 'badge-purple', 'Diproses' => 'badge-orange', 'Selesai' => 'badge-green', 'Ditolak' => 'badge-red', default => 'badge-gray' } }}">{{ $pengaduan->status }}</span>
            </div>
            <div>
                <p style="font-size: 0.8rem; color: #64748b;">Judul</p>
                <p style="font-weight: 600;">{{ $pengaduan->judul }}</p>
            </div>
            <div>
                <p style="font-size: 0.8rem; color: #64748b;">Tanggal Masuk</p>
                <p>{{ $pengaduan->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p style="font-size: 0.8rem; color: #64748b;">Kategori (AI)</p>
                <p>{{ $pengaduan->ai_kategori ?? $pengaduan->kategori?->nama ?? '-' }}</p>
            </div>
            <div>
                <p style="font-size: 0.8rem; color: #64748b;">Urgensi</p>
                <span class="badge {{ match($pengaduan->ai_urgensi) { 'Darurat' => 'badge-red', 'Perlu Perhatian' => 'badge-yellow', default => 'badge-green' } }}">{{ $pengaduan->ai_urgensi }}</span>
            </div>
        </div>

        {{-- TIMELINE --}}
        <h4 style="font-size: 1rem; font-weight: 700; margin: 1.5rem 0 1rem;">📌 Timeline Progres</h4>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot active"></div>
                <div class="timeline-content">
                    <h4>Diterima</h4>
                    <p>{{ $pengaduan->created_at->format('d M Y, H:i') }} — Pengaduan berhasil diterima sistem</p>
                </div>
            </div>
            @foreach($pengaduan->tindakLanjut->sortBy('created_at') as $tl)
            <div class="timeline-item">
                <div class="timeline-dot {{ $tl->status === $pengaduan->status ? 'active' : '' }}"></div>
                <div class="timeline-content">
                    <h4>{{ $tl->status }}</h4>
                    <p>{{ $tl->tanggal->format('d M Y') }} — {{ $tl->catatan }}</p>
                    <p style="font-size: 0.75rem; opacity: 0.7;">Oleh: {{ $tl->user?->name ?? 'Staf' }}</p>
                </div>
            </div>
            @endforeach
        </div>

        @if($pengaduan->status === 'Selesai' && !$pengaduan->rating)
        <div style="margin-top: 1.5rem; padding: 1rem; background: #eff6ff; border-radius: 12px; text-align: center;">
            <p style="font-size: 0.9rem; color: #1e40af; margin-bottom: 0.5rem;">Pengaduan Anda telah selesai ditangani!</p>
            <a href="{{ route('pengaduan.rating') }}" class="btn btn-primary btn-sm">⭐ Beri Rating</a>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
