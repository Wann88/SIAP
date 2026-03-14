@extends('layouts.admin')
@section('title', 'Kegiatan Saya')

@section('content')
<div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
    <a href="{{ route('anggota.kegiatan.create') }}" class="btn btn-primary btn-sm">+ Tambah Kegiatan</a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Tanggal</th><th>Jenis</th><th>Lokasi</th><th>Deskripsi</th></tr></thead>
            <tbody>
                @forelse($kegiatan as $k)
                <tr>
                    <td style="font-weight: 600;">{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                    <td><span class="badge badge-blue">{{ $k->jenis }}</span></td>
                    <td>{{ $k->lokasi }}</td>
                    <td>{{ Str::limit($k->deskripsi, 80) }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; padding: 2rem; color: #94a3b8;">Belum ada kegiatan tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $kegiatan->links() }}</div>
</div>
@endsection
