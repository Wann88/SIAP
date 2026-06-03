@extends('layouts.admin')
@section('title', 'Tambah Anggota')

@section('content')
<a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>

<div class="card" style="max-width: 700px;">
    <h3 class="card-title" style="margin-bottom: 1.25rem;">Tambah Anggota Baru</h3>
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="name" class="form-input" value="{{ old('name') }}" required></div>
            <div class="form-group"><label class="form-label">Username *</label><input type="text" name="username" class="form-input" value="{{ old('username') }}" required></div>
            <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-input" value="{{ old('email') }}" required></div>
            <div class="form-group"><label class="form-label">Password *</label><input type="password" name="password" class="form-input" required></div>
            <div class="form-group"><label class="form-label">Role *</label>
                <select name="role" id="roleSelect" class="form-select" required>
                    <option value="">— Pilih —</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="staf" {{ old('role') == 'staf' ? 'selected' : '' }}>Staf DPRD</option>
                    <option value="anggota" {{ old('role') == 'anggota' ? 'selected' : '' }}>Anggota DPRD</option>
                </select>
            </div>
            <div class="form-group"><label class="form-label">Jabatan</label><input type="text" name="jabatan" class="form-input" value="{{ old('jabatan') }}"></div>
        </div>

        <div id="anggotaFields" style="display: none; margin-top: 1rem; padding-top: 1rem; border-top: 2px solid #f1f5f9;">
            <h4 style="font-weight: 700; margin-bottom: 1rem;">Data Anggota DPRD</h4>
            <div class="form-grid">
                <div class="form-group"><label class="form-label">NIK (16 digit)</label><input type="text" name="nik" class="form-input" maxlength="16" value="{{ old('nik') }}"></div>
                <div class="form-group"><label class="form-label">Fraksi</label><input type="text" name="fraksi" class="form-input" value="{{ old('fraksi') }}"></div>
                <div class="form-group"><label class="form-label">Komisi</label>
                    <select name="komisi_id" class="form-select">
                        <option value="">— Pilih —</option>
                        @foreach($komisi as $k)<option value="{{ $k->id }}" {{ old('komisi_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>@endforeach
                    </select>
                </div>
                <div class="form-group"><label class="form-label">No HP</label><input type="text" name="no_hp" class="form-input" value="{{ old('no_hp') }}"></div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Simpan</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('roleSelect').addEventListener('change', function() {
    document.getElementById('anggotaFields').style.display = this.value === 'anggota' ? 'block' : 'none';
});
if (document.getElementById('roleSelect').value === 'anggota') document.getElementById('anggotaFields').style.display = 'block';
</script>
@endsection
