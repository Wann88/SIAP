@extends('layouts.admin')
@section('title', 'Detail Pengaduan')

@section('content')
<a href="{{ route('staf.pengaduan.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>

<div class="grid-2">
    {{-- LEFT: Detail --}}
    <div>
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">📋 Data Pengaduan</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div><span style="font-size: 0.75rem; color: #64748b;">Nomor Tiket</span><p style="font-weight: 700; color: #2563eb;">{{ $pengaduan->ticket_number }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Status</span><br><span class="badge {{ $pengaduan->status_badge }}">{{ $pengaduan->status }}</span></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Pelapor</span><p style="font-weight: 600;">{{ $pengaduan->nama_pelapor }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">NIK</span><p>{{ $pengaduan->nik }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">No HP</span><p>{{ $pengaduan->no_hp }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Email</span><p>{{ $pengaduan->email ?? '-' }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Kecamatan</span><p>{{ $pengaduan->kecamatan }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Kelurahan</span><p>{{ $pengaduan->kelurahan }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Tanggal Masuk</span><p>{{ $pengaduan->created_at->format('d M Y, H:i') }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Komisi</span><p>{{ $pengaduan->komisi?->nama ?? '-' }}</p></div>
            </div>
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f1f5f9;">
                <span style="font-size: 0.75rem; color: #64748b;">Judul</span>
                <p style="font-weight: 700; font-size: 1.05rem;">{{ $pengaduan->judul }}</p>
            </div>
            <div style="margin-top: 0.75rem;">
                <span style="font-size: 0.75rem; color: #64748b;">Isi Pengaduan</span>
                <p style="line-height: 1.6; margin-top: 0.25rem;">{{ $pengaduan->isi }}</p>
            </div>
        </div>

        {{-- AI Results --}}
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">🤖 Hasil Klasifikasi AI</h3>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div style="padding: 1rem; background: #eff6ff; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Kategori AI</p>
                    <p style="font-weight: 700; color: #2563eb;">{{ $pengaduan->ai_kategori ?? 'Belum diproses' }}</p>
                </div>
                <div style="padding: 1rem; background: #f0fdf4; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Confidence Score</p>
                    <p style="font-weight: 700; color: #16a34a;">{{ $pengaduan->ai_confidence ? number_format($pengaduan->ai_confidence * 100, 1) . '%' : '-' }}</p>
                </div>
                <div style="padding: 1rem; background: {{ match($pengaduan->ai_urgensi) { 'Darurat' => '#fef2f2', 'Perlu Perhatian' => '#fffbeb', default => '#f0fdf4' } }}; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Sentimen / Urgensi</p>
                    <p style="font-weight: 700;">{{ $pengaduan->ai_sentimen ?? '-' }}</p>
                </div>
                <div style="padding: 1rem; background: #faf5ff; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Rating Warga</p>
                    <p style="font-weight: 700; color: #9333ea;">{{ $pengaduan->rating ? '⭐ ' . $pengaduan->rating . '/5' : 'Belum dinilai' }}</p>
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">📌 Riwayat Tindak Lanjut</h3>
            <div class="timeline">
                <div class="timeline-item"><div class="timeline-dot active"></div><div class="timeline-content"><h4>Diterima</h4><p>{{ $pengaduan->created_at->format('d M Y, H:i') }}</p></div></div>
                @foreach($pengaduan->tindakLanjut->sortBy('created_at') as $tl)
                <div class="timeline-item"><div class="timeline-dot active"></div><div class="timeline-content"><h4>{{ $tl->status }}</h4><p>{{ $tl->tanggal->format('d M Y') }} — {{ $tl->catatan }}</p><p style="font-size: 0.75rem; color: #94a3b8;">oleh {{ $tl->user?->name }}</p></div></div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- RIGHT: Actions --}}
    <div>
        {{-- Form Tindak Lanjut --}}
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">📝 Tindak Lanjut</h3>
            <form action="{{ route('staf.pengaduan.tindak-lanjut', $pengaduan->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Status Baru</label>
                    <select name="status" class="form-select" required>
                        <option value="">— Pilih —</option>
                        <option value="Diverifikasi">Diverifikasi</option>
                        <option value="Diproses">Sedang Diproses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan Tindak Lanjut</label>
                    <textarea name="catatan" class="form-textarea" rows="3" required placeholder="Tuliskan tindakan yang dilakukan..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Simpan Tindak Lanjut</button>
            </form>
        </div>

        {{-- Form Disposisi --}}
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">↪️ Disposisi ke Komisi</h3>
            <form action="{{ route('staf.pengaduan.disposisi', $pengaduan->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Komisi Tujuan</label>
                    <select name="komisi_tujuan_id" class="form-select" required>
                        <option value="">— Pilih Komisi —</option>
                        @foreach($komisiList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Alasan Disposisi</label>
                    <textarea name="alasan" class="form-textarea" rows="3" required placeholder="Alasan disposisi ke komisi tujuan..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan Tambahan (opsional)</label>
                    <textarea name="catatan" class="form-textarea" rows="2" placeholder="Catatan tambahan..."></textarea>
                </div>
                <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center;">Disposisi Pengaduan</button>
            </form>
        </div>
    </div>
</div>
@endsection
