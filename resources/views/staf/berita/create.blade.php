@extends('layouts.admin')
@section('title', 'Tambah Berita')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h3 class="card-title">Tulis Berita Baru</h3>
    <form action="{{ route('staf.berita.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label class="form-label">Judul Berita</label>
            <input type="text" name="judul" class="form-input" required placeholder="Masukkan judul berita...">
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Produk Legislasi">Produk Legislasi</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Draft">Draft</option>
                    <option value="Published">Published</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Thumbnail (Max 2MB)</label>
            <input type="file" name="thumbnail" class="form-input" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label">Isi Berita</label>
            <textarea name="isi" class="form-input" rows="12" required placeholder="Tulis isi berita di sini..."></textarea>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button class="btn btn-primary">Simpan Berita</button>
            <a href="{{ route('staf.berita.index') }}" class="btn btn-secondary" style="border: 1px solid #e2e8f0;">Batal</a>
        </div>
    </form>
</div>
@endsection
