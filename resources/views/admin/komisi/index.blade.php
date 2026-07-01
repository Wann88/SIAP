@extends('layouts.admin')
@section('title', 'Kelola Komisi')

@section('content')
<div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
    <a href="{{ route('admin.komisi.create') }}" class="btn btn-primary btn-sm">+ Tambah Komisi</a>
</div>
<div class="card">
    <table>
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah Anggota</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($komisi as $k)
            <tr>
                <td style="font-weight: 600;">{{ $k->nama }}</td>
                <td>{{ $k->deskripsi ?? '-' }}</td>
                <td>{{ $k->anggota_count }}</td>
                <td>
                    <a href="{{ route('admin.komisi.edit', $k->id) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.komisi.destroy', $k->id) }}" method="POST" style="display:inline;"
                        data-confirm
                        data-confirm-title="Hapus Komisi?"
                        data-confirm-text="Komisi {{ $k->nama }} akan dihapus. Pastikan tidak ada anggota yang terdaftar."
                        data-confirm-btn="Ya, Hapus">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
