@extends('layouts.admin')
@section('title', 'Jadwal Rapat')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.5rem; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Komisi</label>
            <select name="komisi" class="form-select">
                <option value="">Semua</option>
                @foreach($komisiList as $k)
                <option value="{{ $k->id }}" {{ request('komisi') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Bulan</label>
            <select name="bulan" class="form-select">
                <option value="">Semua</option>
                @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                @endfor
            </select>
        </div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
    </form>
    <a href="{{ route('staf.jadwal.create') }}" class="btn btn-primary btn-sm">+ Tambah Jadwal</a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Nama Rapat</th><th>Komisi</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th>Kehadiran</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($jadwal as $j)
                <tr>
                    <td style="font-weight: 600;">{{ $j->nama_rapat }}</td>
                    <td>{{ $j->komisi->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                    <td>{{ $j->waktu_mulai }}{{ $j->waktu_selesai ? ' - '.$j->waktu_selesai : '' }}</td>
                    <td>{{ $j->lokasi }}</td>
                    <td><a href="{{ route('staf.kehadiran.show', $j->id) }}" class="btn btn-outline btn-sm">📋 Absensi</a></td>
                    <td style="white-space: nowrap;">
                        <a href="{{ route('staf.jadwal.edit', $j->id) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form action="{{ route('staf.jadwal.destroy', $j->id) }}" method="POST" style="display:inline;"
                            data-confirm
                            data-confirm-title="Hapus Jadwal Rapat?"
                            data-confirm-text="Jadwal '{{ $j->nama_rapat }}' dan data kehadiran terkait akan dihapus permanen."
                            data-confirm-btn="Ya, Hapus">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; padding: 2rem; color: #94a3b8;">Belum ada jadwal rapat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $jadwal->withQueryString()->links() }}</div>
</div>
@endsection
