@extends('layouts.admin')
@section('title', 'Edit User')

@section('content')
<a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>

<div class="card" style="max-width: 700px;">
    <h3 class="card-title" style="margin-bottom: 1.25rem;">Edit User: {{ $user->name }}</h3>
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Nama *</label><input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required></div>
            <div class="form-group"><label class="form-label">Username *</label><input type="text" name="username" class="form-input" value="{{ old('username', $user->username) }}" required></div>
            <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required></div>
            <div class="form-group"><label class="form-label">Password (kosongkan jika tidak ubah)</label><input type="password" name="password" class="form-input"></div>
            <div class="form-group"><label class="form-label">Role *</label>
                <select name="role" class="form-select" required>
                    @foreach(['admin','staf','anggota'] as $r)
                    <option value="{{ $r }}" {{ $user->role == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group"><label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $user->is_active ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$user->is_active ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="form-group"><label class="form-label">Jabatan</label><input type="text" name="jabatan" class="form-input" value="{{ old('jabatan', $user->jabatan) }}"></div>
        </div>

        <div id="anggotaFields" style="display: {{ $user->role == 'anggota' ? 'block' : 'none' }}; margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed #e2e8f0;">
            <h4 style="margin-bottom: 1rem; color: #1e293b;">Data Anggota DPRD (Form #9)</h4>
            <div class="form-grid">
                <div class="form-group"><label class="form-label">NIK (16 digit) *</label><input type="text" name="nik" class="form-input" value="{{ old('nik', $user->anggotaDprd->nik ?? '') }}" maxlength="16"></div>
                <div class="form-group"><label class="form-label">Fraksi *</label><input type="text" name="fraksi" class="form-input" value="{{ old('fraksi', $user->anggotaDprd->fraksi ?? '') }}"></div>
                <div class="form-group"><label class="form-label">Komisi *</label>
                    <select name="komisi_id" class="form-select">
                        <option value="">Pilih Komisi</option>
                        @foreach($komisi as $k)
                        <option value="{{ $k->id }}" {{ ($user->anggotaDprd->komisi_id ?? '') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-input" value="{{ old('no_hp', $user->anggotaDprd->no_hp ?? '') }}"></div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 1.5rem;">Simpan Perubahan</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.querySelector('select[name="role"]').addEventListener('change', function() {
    document.getElementById('anggotaFields').style.display = this.value === 'anggota' ? 'block' : 'none';
});
</script>
@endsection
