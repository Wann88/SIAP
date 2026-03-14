@extends('layouts.admin')
@section('title', 'Tambah Jadwal Rapat')

@section('content')
<a href="{{ route('staf.jadwal.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>

<div class="card" style="max-width: 700px;">
    <h3 class="card-title" style="margin-bottom: 1.25rem;">Tambah Jadwal Rapat Baru</h3>
    <form action="{{ route('staf.jadwal.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Nama Rapat *</label><input type="text" name="nama_rapat" class="form-input" value="{{ old('nama_rapat') }}" required></div>
            <div class="form-group"><label class="form-label">Komisi *</label>
                <select name="komisi_id" class="form-select" required>
                    <option value="">— Pilih —</option>
                    @foreach($komisi as $k)<option value="{{ $k->id }}" {{ old('komisi_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>@endforeach
                </select>
            </div>
            <div class="form-group"><label class="form-label">Tanggal *</label><input type="date" name="tanggal" class="form-input" value="{{ old('tanggal') }}" required></div>
            <div class="form-group"><label class="form-label">Waktu Mulai *</label><input type="time" name="waktu_mulai" class="form-input" value="{{ old('waktu_mulai') }}" required></div>
            <div class="form-group"><label class="form-label">Waktu Selesai</label><input type="time" name="waktu_selesai" class="form-input" value="{{ old('waktu_selesai') }}"></div>
            <div class="form-group"><label class="form-label">Lokasi *</label><input type="text" name="lokasi" class="form-input" value="{{ old('lokasi') }}" required></div>
        </div>
        <div class="form-group"><label class="form-label">Agenda *</label><textarea name="agenda" class="form-textarea" rows="3" required>{{ old('agenda') }}</textarea></div>
        <div class="form-group"><label class="form-label">Catatan Tambahan</label><textarea name="catatan" class="form-textarea" rows="2">{{ old('catatan') }}</textarea></div>
        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
    </form>
</div>
@endsection
