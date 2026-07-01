@extends('layouts.admin')
@section('title', 'Kelola Kategori')
@section('content')
<div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
</div>
<div class="card">
    <table>
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah Pengaduan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($kategori as $k)
            <tr>
                <td style="font-weight: 600;">{{ $k->nama }}</td>
                <td>{{ $k->deskripsi ?? '-' }}</td>
                <td>{{ $k->pengaduan_count }}</td>
                <td><span class="badge {{ $k->is_active ? 'badge-green' : 'badge-gray' }}">{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    <a href="{{ route('admin.kategori.edit', $k->id) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" style="display:inline;"
                        data-confirm
                        data-confirm-title="Hapus Kategori?"
                        data-confirm-text="Kategori {{ $k->nama }} akan dihapus. Pengaduan yang terkait tidak akan terhapus."
                        data-confirm-btn="Ya, Hapus">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
