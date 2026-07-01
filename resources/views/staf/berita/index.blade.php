@extends('layouts.admin')
@section('title', 'Kelola Berita & Pengumuman')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 class="card-title">Daftar Berita</h3>
        <a href="{{ route('staf.berita.create') }}" class="btn btn-primary btn-sm">➕ Tambah Berita</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Thumbnail</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal Publish</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($berita as $idx => $b)
                <tr>
                    <td>{{ $berita->firstItem() + $idx }}</td>
                    <td>
                        @if($b->thumbnail)
                            <img src="{{ asset('storage/' . $b->thumbnail) }}" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                        @else
                            <div style="width: 80px; height: 50px; background: #e2e8f0; border-radius: 4px; display: flex; align-items:center; justify-content:center; color:#94a3b8; font-size: 0.7rem;">No Image</div>
                        @endif
                    </td>
                    <td style="font-weight: 600;">{{ $b->judul }}</td>
                    <td><span class="badge badge-blue">{{ $b->kategori }}</span></td>
                    <td>
                        <span class="badge {{ $b->status === 'Published' ? 'badge-green' : 'badge-yellow' }}">
                            {{ $b->status }}
                        </span>
                    </td>
                    <td>{{ $b->tanggal_publish ? $b->tanggal_publish->format('d/m/Y') : '-' }}</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('staf.berita.edit', $b->id) }}" class="btn btn-yellow btn-sm" style="padding: 0.25rem 0.5rem;">⚙️</a>
                            <form action="{{ route('staf.berita.destroy', $b->id) }}" method="POST"
                                data-confirm
                                data-confirm-title="Hapus Berita?"
                                data-confirm-text="Berita '{{ Str::limit($b->judul, 50) }}' akan dihapus permanen."
                                data-confirm-btn="Ya, Hapus">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" style="padding: 0.25rem 0.5rem;">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; color: #94a3b8;">Belum ada berita</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1rem;">
        {{ $berita->links() }}
    </div>
</div>
@endsection
