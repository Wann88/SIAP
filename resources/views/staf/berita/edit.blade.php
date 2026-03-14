@extends('layouts.admin')
@section('title', 'Edit Berita')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h3 class="card-title">Edit Berita: {{ $berita->judul }}</h3>
    <form action="{{ route('staf.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Judul Berita</label>
            <input type="text" name="judul" class="form-input" required value="{{ $berita->judul }}">
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="Kegiatan" {{ $berita->kategori === 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                    <option value="Pengumuman" {{ $berita->kategori === 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    <option value="Produk Legislasi" {{ $berita->kategori === 'Produk Legislasi' ? 'selected' : '' }}>Produk Legislasi</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Draft" {{ $berita->status === 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Published" {{ $berita->status === 'Published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Thumbnail (Kosongkan jika tidak ingin ganti)</label>
            @if($berita->thumbnail)
                <div style="margin-bottom: 0.5rem;"><img src="{{ asset('storage/' . $berita->thumbnail) }}" style="height: 100px; border-radius: 8px;"></div>
            @endif
            <input type="file" name="thumbnail" class="form-input" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label">Isi Berita</label>
            <textarea name="isi" class="form-input" rows="12" required>{{ $berita->isi }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button class="btn btn-primary">Perbarui Berita</button>
            <a href="{{ route('staf.berita.index') }}" class="btn btn-secondary" style="border: 1px solid #e2e8f0;">Batal</a>
        </div>
    </form>
</div>
@endsection
