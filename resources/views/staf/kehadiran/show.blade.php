@extends('layouts.admin')
@section('title', 'Absensi Rapat')

@section('content')
<a href="{{ route('staf.jadwal.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali ke Jadwal</a>

<div class="card" style="margin-bottom: 1rem;">
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
        <div><span style="font-size: 0.75rem; color: #64748b;">Nama Rapat</span><p style="font-weight: 700;">{{ $jadwal->nama_rapat }}</p></div>
        <div><span style="font-size: 0.75rem; color: #64748b;">Komisi</span><p>{{ $jadwal->komisi->nama }}</p></div>
        <div><span style="font-size: 0.75rem; color: #64748b;">Tanggal</span><p>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }} — {{ $jadwal->waktu_mulai }}</p></div>
    </div>
</div>

<div class="card">
    <h3 class="card-title" style="margin-bottom: 1rem;">📋 Daftar Hadir Anggota</h3>
    <form action="{{ route('staf.kehadiran.store', $jadwal->id) }}" method="POST">
        @csrf
        <table>
            <thead>
                <tr><th style="width: 40px;">#</th><th>Nama Anggota</th><th>Komisi</th><th style="width: 160px;">Status Kehadiran</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                @foreach($allAnggota as $idx => $a)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td style="font-weight: 600;">{{ $a->user->name ?? '-' }}</td>
                    <td>{{ $a->komisi->nama ?? '-' }}</td>
                    <td>
                        <input type="hidden" name="kehadiran[{{ $idx }}][anggota_id]" value="{{ $a->id }}">
                        <select name="kehadiran[{{ $idx }}][status]" class="form-select" style="padding: 0.4rem;">
                            <option value="Hadir" {{ ($existing[$a->id] ?? '') == 'Hadir' ? 'selected' : '' }}>✅ Hadir</option>
                            <option value="Izin" {{ ($existing[$a->id] ?? '') == 'Izin' ? 'selected' : '' }}>📝 Izin</option>
                            <option value="Tidak Hadir" {{ ($existing[$a->id] ?? '') == 'Tidak Hadir' ? 'selected' : '' }}>❌ Tidak Hadir</option>
                        </select>
                    </td>
                    <td><input type="text" name="kehadiran[{{ $idx }}][keterangan]" class="form-input" style="padding: 0.4rem;" placeholder="Opsional..."></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">💾 Simpan Kehadiran</button>
        </div>
    </form>
</div>
@endsection
