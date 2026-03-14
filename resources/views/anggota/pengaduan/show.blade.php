@extends('layouts.admin')
@section('title', 'Detail Aspirasi')

@section('content')
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('anggota.pengaduan.index') }}" class="btn btn-secondary btn-sm">← Kembali ke Daftar</a>
</div>

<div class="grid-2-1">
    <div class="card">
        <h3 class="card-title" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem; margin-bottom: 1.5rem;">
            Detail Pengaduan #{{ $pengaduan->kode }}
        </h3>
        
        <div style="margin-bottom: 2rem;">
            <div style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem;">
                @if($pengaduan->kategori)
                    <span class="badge badge-blue">{{ $pengaduan->kategori->nama }}</span>
                @elseif($pengaduan->ai_kategori)
                    <span class="badge badge-blue">{{ $pengaduan->ai_kategori }} <small>(AI)</small></span>
                @else
                    <span class="badge badge-secondary">-</span>
                @endif
                <span class="badge badge-indigo">Komisi: {{ $pengaduan->komisi?->nama ?? '-' }}</span>
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 1rem;">{{ $pengaduan->judul }}</h2>
            <div style="color: #475569; line-height: 1.6; background: #f8fafc; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #cbd5e1;">
                {!! nl2br(e($pengaduan->isi)) !!}
            </div>
        </div>

        @if($pengaduan->foto)
        <div style="margin-bottom: 2rem;">
            <h4 style="margin-bottom: 1rem;">Lampiran Foto:</h4>
            <img src="{{ asset('storage/' . $pengaduan->foto) }}" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        </div>
        @endif

        <div style="border-top: 1px solid #f1f5f9; padding-top: 1.5rem;">
            <h4 style="margin-bottom: 1rem;">🕒 Riwayat Penanganan</h4>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($pengaduan->tindakLanjut->sortByDesc('created_at') as $tl)
                <div style="padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="font-weight: 700; color: #1e293b;">{{ $tl->user->name }}</span>
                        <span style="font-size: 0.8rem; color: #94a3b8;">{{ $tl->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p style="color: #475569; font-size: 0.95rem;">{{ $tl->keterangan }}</p>
                    @if($tl->foto)
                    <a href="{{ asset('storage/'.$tl->foto) }}" target="_blank" style="font-size: 0.8rem; color: #2563eb; margin-top: 0.5rem; display: inline-block;">📎 Lampiran Bukti</a>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="card shadow-sm">
            <h4 class="card-title">Info Pelapor</h4>
            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1rem;">
                <div><label style="font-size: 0.8rem; color: #94a3b8;">Nama</label><p style="font-weight: 600;">{{ $pengaduan->nama_pelapor }}</p></div>
                <div><label style="font-size: 0.8rem; color: #94a3b8;">Email</label><p style="font-weight: 600;">{{ $pengaduan->email_pelapor }}</p></div>
                <div><label style="font-size: 0.8rem; color: #94a3b8;">Lokasi Kejadian</label><p style="font-weight: 600;">{{ $pengaduan->kecamatan }}, {{ $pengaduan->kelurahan }}</p></div>
            </div>
        </div>

        <div class="card shadow-sm" style="background: #f0fdf4; border-color: #bbf7d0;">
            <h4 class="card-title" style="color: #166534;">Status Saat Ini</h4>
            <div style="margin-top: 1rem; text-align: center;">
                 <span class="badge badge-green" style="font-size: 1rem; padding: 0.5rem 1rem;">{{ $pengaduan->status }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
