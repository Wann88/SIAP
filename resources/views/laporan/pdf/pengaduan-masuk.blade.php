@extends('laporan.layouts.pdf', ['title' => 'Laporan Pengaduan Masuk per Periode', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>No. Tiket</th>
            <th>Pelapor</th>
            <th>Judul Pengaduan</th>
            <th>Kategori</th>
            <th>Urgensi</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $p)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ $p->ticket_number }}</td>
            <td>{{ $p->nama_pelapor }}</td>
            <td>{{ $p->judul }}</td>
            <td>{{ $p->ai_kategori ?? '-' }}</td>
            <td>{{ $p->ai_urgensi ?? '-' }}</td>
            <td>{{ $p->status }}</td>
            <td>{{ $p->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
