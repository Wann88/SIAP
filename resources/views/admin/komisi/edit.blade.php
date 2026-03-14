@extends('layouts.admin')
@section('title', 'Edit Komisi')
@section('content')
<a href="{{ route('admin.komisi.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>
<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.komisi.update', $komisi->id) }}" method="POST">@csrf @method('PUT')
        <div class="form-group"><label class="form-label">Nama *</label><input type="text" name="nama" class="form-input" value="{{ $komisi->nama }}" required></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-textarea" rows="3">{{ $komisi->deskripsi }}</textarea></div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
