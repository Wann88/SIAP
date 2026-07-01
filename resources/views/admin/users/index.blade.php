@extends('layouts.admin')
@section('title', 'Manajemen Anggota')

@section('content')
<div class="card-header" style="margin-bottom: 1rem;">
    <h3></h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">+ Tambah Anggota</a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Jabatan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td style="font-weight: 600;">{{ $u->name }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge {{ match($u->role) { 'admin' => 'badge-red', 'staf' => 'badge-blue', 'anggota' => 'badge-purple' } }}">{{ ucfirst($u->role) }}</span></td>
                    <td>{{ $u->jabatan ?? '-' }}</td>
                    <td><span class="badge {{ $u->is_active ? 'badge-green' : 'badge-gray' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td style="white-space: nowrap;">
                        <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline;"
                            data-confirm
                            data-confirm-title="Hapus Anggota?"
                            data-confirm-text="Akun {{ $u->name }} akan dihapus permanen dan tidak dapat dikembalikan."
                            data-confirm-btn="Ya, Hapus">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $users->links() }}</div>
</div>
@endsection
