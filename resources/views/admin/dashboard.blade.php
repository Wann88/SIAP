@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">👥</div>
        <div class="stat-info"><h3 data-countup="{{ $totalUsers }}">0</h3><p>User Aktif</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📨</div>
        <div class="stat-info"><h3 data-countup="{{ $totalPengaduan }}">0</h3><p>Total Pengaduan</p></div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">👥 Anggota Terbaru</h3>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <table>
            <thead><tr><th>Nama</th><th>Role</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($recentUsers as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td><span class="badge badge-blue">{{ ucfirst($u->role) }}</span></td>
                    <td><span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📨 Pengaduan Terbaru</h3>
        </div>
        <table>
            <thead><tr><th>Tiket</th><th>Judul</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($recentPengaduan as $p)
                <tr>
                    <td style="color: #2563eb; font-weight: 600;">{{ $p->ticket_number }}</td>
                    <td>{{ Str::limit($p->judul, 25) }}</td>
                    <td><span class="badge {{ match($p->status) { 'Selesai' => 'badge-green', 'Ditolak' => 'badge-red', default => 'badge-blue' } }}">{{ $p->status }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
