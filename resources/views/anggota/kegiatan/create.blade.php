@extends('layouts.admin')
@section('title', 'Tambah Kegiatan')

@section('content')
<a href="{{ route('anggota.kegiatan.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>

<div class="card" style="max-width: 600px;">
    <h3 class="card-title" style="margin-bottom: 1.25rem;">📝 Catat Kegiatan Baru</h3>
    <form action="{{ route('anggota.kegiatan.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Jenis Kegiatan *</label>
            <select name="jenis" class="form-select" required>
                <option value="">— Pilih —</option>
                <option value="Reses">Reses</option>
                <option value="Kunjungan Lapangan">Kunjungan Lapangan</option>
                <option value="Sosialisasi Perda">Sosialisasi Perda</option>
                <option value="Pertemuan Konstituen">Pertemuan Konstituen</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Tanggal *</label><input type="date" name="tanggal" class="form-input" required></div>
            <div class="form-group"><label class="form-label">Lokasi *</label><input type="text" name="lokasi" class="form-input" required placeholder="Contoh: Kelurahan Sungai Miai"></div>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi Kegiatan *</label>
            <textarea name="deskripsi" class="form-textarea" rows="4" required placeholder="Jelaskan detail kegiatan yang dilakukan..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Kegiatan</button>
    </form>
</div>
@endsection
