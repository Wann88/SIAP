@extends('layouts.admin')
@section('title', 'Tambah Kategori')
@section('content')
<a href="{{ route('admin.kategori.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>
<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.kategori.store') }}" method="POST">@csrf
        <div class="form-group"><label class="form-label">Nama Kategori *</label><input type="text" name="nama" class="form-input" required></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-textarea" rows="3"></textarea></div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
