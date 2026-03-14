@extends('layouts.admin')
@section('title', 'Edit Kategori')
@section('content')
<a href="{{ route('admin.kategori.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>
<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">@csrf @method('PUT')
        <div class="form-group"><label class="form-label">Nama *</label><input type="text" name="nama" class="form-input" value="{{ $kategori->nama }}" required></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-textarea" rows="3">{{ $kategori->deskripsi }}</textarea></div>
        <div class="form-group"><label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ $kategori->is_active ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ !$kategori->is_active ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
