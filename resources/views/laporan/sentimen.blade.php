@extends('layouts.admin')
@section('title', 'Laporan Sentimen Pengaduan (AI)')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Urgensi</label>
            <select name="urgensi" class="form-select"><option value="">Semua</option><option value="Normal" {{ $urgensi=='Normal'?'selected':'' }}>Normal</option><option value="Perlu Perhatian" {{ $urgensi=='Perlu Perhatian'?'selected':'' }}>Perlu Perhatian</option><option value="Darurat" {{ $urgensi=='Darurat'?'selected':'' }}>Darurat</option></select>
        </div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.sentimen', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.sentimen', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon green">😊</div><div class="stat-info"><h3>{{ $perSentimen['Positif'] ?? 0 }}</h3><p>Positif</p></div></div>
    <div class="stat-card"><div class="stat-icon blue">😐</div><div class="stat-info"><h3>{{ $perSentimen['Netral'] ?? 0 }}</h3><p>Netral</p></div></div>
    <div class="stat-card"><div class="stat-icon red">😠</div><div class="stat-info"><h3>{{ $perSentimen['Negatif'] ?? 0 }}</h3><p>Negatif</p></div></div>
    <div class="stat-card"><div class="stat-icon yellow">🚨</div><div class="stat-info"><h3>{{ $perUrgensi['Darurat'] ?? 0 }}</h3><p>Darurat</p></div></div>
</div>
<div class="grid-2">
    <div class="card"><h3 class="card-title">😊 Distribusi Sentimen</h3><div id="chartSentimen" style="height: 280px;"></div></div>
    <div class="card"><h3 class="card-title">🚨 Distribusi Urgensi</h3><div id="chartUrgensi" style="height: 280px;"></div></div>
</div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Data Lengkap ({{ $data->count() }})</h3>
    <div class="table-wrapper"><table><thead><tr><th>Tiket</th><th>Judul</th><th>Kategori AI</th><th>Sentimen</th><th>Urgensi</th><th>Tanggal</th></tr></thead>
    <tbody>@foreach($data as $p)<tr>
        <td style="font-weight:600;">{{ $p->ticket_number }}</td><td>{{ Str::limit($p->judul, 40) }}</td>
        <td><span class="badge badge-blue">{{ $p->ai_kategori }}</span></td>
        <td><span class="badge {{ $p->ai_sentimen==='Negatif'?'badge-red':($p->ai_sentimen==='Positif'?'badge-green':'badge-blue') }}">{{ $p->ai_sentimen }}</span></td>
        <td><span class="badge {{ $p->ai_urgensi==='Darurat'?'badge-red':($p->ai_urgensi==='Perlu Perhatian'?'badge-yellow':'badge-green') }}">{{ $p->ai_urgensi }}</span></td>
        <td>{{ $p->created_at->format('d/m/Y') }}</td></tr>@endforeach</tbody></table></div>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartSentimen"), { chart: { type: 'pie', height: 280, fontFamily: 'Inter' }, series: @json(collect($perSentimen)->values()), labels: @json(collect($perSentimen)->keys()), colors: ['#22c55e','#3b82f6','#ef4444'] }).render();
new ApexCharts(document.querySelector("#chartUrgensi"), { chart: { type: 'pie', height: 280, fontFamily: 'Inter' }, series: @json(collect($perUrgensi)->values()), labels: @json(collect($perUrgensi)->keys()), colors: ['#22c55e','#f59e0b','#ef4444'] }).render();
</script>
@endsection
