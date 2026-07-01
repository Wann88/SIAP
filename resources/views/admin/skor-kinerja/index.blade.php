@extends('layouts.admin')
@section('title', 'Skor Kinerja Anggota')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
    <form method="GET" style="display: flex; gap: 0.5rem; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Periode</label>
            <select name="periode" class="form-select">
                @if($periodes->count() > 0)
                    @foreach($periodes as $p)
                    <option value="{{ $p }}" {{ $periode == $p ? 'selected' : '' }}>{{ \Carbon\Carbon::parse($p . '-01')->translatedFormat('F Y') }}</option>
                    @endforeach
                @else
                    <option value="{{ now()->format('Y-m') }}">{{ now()->translatedFormat('F Y') }}</option>
                @endif
            </select>
        </div>
        <button class="btn btn-outline btn-sm" style="height: 38px;">Lihat</button>
    </form>
    <form action="{{ route('admin.skor-kinerja.recalculate') }}" method="POST" style="display: flex; gap: 0.5rem; align-items: end;">
        @csrf
        <input type="hidden" name="periode" value="{{ $periode }}">
        <button class="btn btn-primary btn-sm"
            data-swal-confirm
            data-swal-title="Hitung Ulang Skor?"
            data-swal-text="Skor kinerja semua anggota untuk periode ini akan dihitung ulang berdasarkan data terkini."
            data-swal-btn="Ya, Hitung Ulang"
            data-swal-icon="question">🔄 Hitung Ulang Skor</button>
    </form>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>#</th><th>Nama Anggota</th><th>Komisi</th><th style="text-align:center;">Kehadiran</th><th style="text-align:center;">Kegiatan</th><th style="text-align:center;">Respons </th><th style="text-align:center;">Total</th><th>Grade</th></tr>
            </thead>
            <tbody>
                @forelse($skorList as $idx => $s)
                @php
                    $grade = match(true) {
                        $s->skor_total >= 80 => ['A', 'badge-green'],
                        $s->skor_total >= 60 => ['B', 'badge-blue'],
                        $s->skor_total >= 40 => ['C', 'badge-yellow'],
                        default => ['D', 'badge-red'],
                    };
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td style="font-weight: 600;">{{ $s->anggotaDprd->user->name ?? '-' }}</td>
                    <td>{{ $s->anggotaDprd->komisi->nama ?? '-' }}</td>
                    <td style="text-align:center;">{{ number_format($s->kehadiran_persen, 0) }}%</td>
                    <td style="text-align:center;">{{ $s->kegiatan_count }} kegiatan</td>
                    <td style="text-align:center;">{{ number_format($s->respons_rate, 0) }}%</td>
                    <td style="text-align:center; font-weight: 800; font-size: 1.1rem;">{{ number_format($s->skor_total, 1) }}</td>
                    <td><span class="badge {{ $grade[1] }}">{{ $grade[0] }}</span></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align: center; padding: 2rem; color: #94a3b8;">Belum ada data skor. Klik "Hitung Ulang Skor" untuk generate.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($skorList->count() > 0)
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 1rem;">📊 Distribusi Skor</h3>
    <div id="skorChart" style="height: 300px;"></div>
</div>
@endif
@endsection

@section('scripts')
@if($skorList->count() > 0)
<script>
new ApexCharts(document.querySelector("#skorChart"), {
    chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Inter' },
    series: [
        { name: 'Kehadiran', data: @json($skorList->pluck('kehadiran_persen')) },
        { name: 'Kegiatan', data: @json($skorList->map(fn($s) => min($s->kegiatan_count * 10, 100))) },
        { name: 'Respons', data: @json($skorList->pluck('respons_rate')) },
    ],
    xaxis: { categories: @json($skorList->map(fn($s) => $s->anggotaDprd->user->name ?? '-')) },
    colors: ['#2563eb', '#22c55e', '#a855f7'],
    plotOptions: { bar: { borderRadius: 4, columnWidth: '60%' }},
    dataLabels: { enabled: false },
    legend: { position: 'top' },
}).render();
</script>
@endif
@endsection
