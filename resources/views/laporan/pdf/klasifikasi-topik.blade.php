@extends('laporan.layouts.pdf', ['title' => 'Laporan Klasifikasi Pengaduan per Topik (AI)', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<h3>Ringkasan per Topik</h3>
<table>
    <thead>
        <tr>
            <th>Topik / Kategori</th>
            <th class="text-center">Jumlah</th>
            <th class="text-center">Avg Confidence</th>
        </tr>
    </thead>
    <tbody>
        @foreach($perTopik as $topik => $info)
        <tr>
            <td>{{ $topik }}</td>
            <td class="text-center">{{ $info['count'] }}</td>
            <td class="text-center">{{ $info['avg_confidence'] }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3 style="margin-top: 30px;">Detail Data</h3>
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Tiket</th>
            <th>Judul</th>
            <th>Topik AI</th>
            <th class="text-center">Confidence</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $p)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ $p->ticket_number }}</td>
            <td>{{ $p->judul }}</td>
            <td>{{ $p->ai_kategori }}</td>
            <td class="text-center">{{ round(($p->ai_confidence ?? 0) * 100) }}%</td>
            <td>{{ $p->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
