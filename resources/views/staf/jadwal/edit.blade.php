@extends('layouts.admin')
@section('title', 'Edit Jadwal Rapat')

@section('content')
<a href="{{ route('staf.jadwal.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>

<div class="card" style="max-width: 700px;">
    <h3 class="card-title" style="margin-bottom: 1.25rem;">Edit Jadwal Rapat</h3>
    <form action="{{ route('staf.jadwal.update', $jadwal->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Nama Rapat *</label><input type="text" name="nama_rapat" class="form-input" value="{{ $jadwal->nama_rapat }}" required></div>
            <div class="form-group"><label class="form-label">Komisi *</label>
                <select name="komisi_id" class="form-select" required>
                    @foreach($komisi as $k)<option value="{{ $k->id }}" {{ $jadwal->komisi_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>@endforeach
                </select>
            </div>
            <div class="form-group"><label class="form-label">Tanggal *</label><input type="date" name="tanggal" class="form-input" value="{{ $jadwal->tanggal }}" required></div>
            <div class="form-group"><label class="form-label">Waktu Mulai *</label><input type="time" name="waktu_mulai" class="form-input" value="{{ $jadwal->waktu_mulai }}" required></div>
            <div class="form-group"><label class="form-label">Waktu Selesai</label><input type="time" name="waktu_selesai" class="form-input" value="{{ $jadwal->waktu_selesai }}"></div>
            <div class="form-group"><label class="form-label">Lokasi *</label><input type="text" name="lokasi" class="form-input" value="{{ $jadwal->lokasi }}" required></div>
        </div>
        <div class="form-group"><label class="form-label">Agenda *</label><textarea name="agenda" class="form-textarea" rows="3" required>{{ $jadwal->agenda }}</textarea></div>
        <div class="form-group"><label class="form-label">Catatan</label><textarea name="catatan" class="form-textarea" rows="2">{{ $jadwal->catatan }}</textarea></div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
