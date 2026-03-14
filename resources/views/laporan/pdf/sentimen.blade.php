@extends('laporan.layouts.pdf', ['title' => 'Laporan Sentimen Pengaduan (AI)', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<h3>Statistik Sentimen & Urgensi</h3>
<table>
    <tr>
        <th>Sentimen</th>
        @foreach($perSentimen as $s => $c) <th>{{ $s }}</th> @endforeach
    </tr>
    <tr>
        <td>Jumlah</td>
        @foreach($perSentimen as $s => $c) <td class="text-center">{{ $c }}</td> @endforeach
    </tr>
</table>

<table style="margin-top: 15px;">
    <tr>
        <th>Urgensi</th>
        @foreach($perUrgensi as $u => $c) <th>{{ $u }}</th> @endforeach
    </tr>
    <tr>
        <td>Jumlah</td>
        @foreach($perUrgensi as $u => $c) <td class="text-center">{{ $c }}</td> @endforeach
    </tr>
</table>

<h3 style="margin-top: 30px;">Data Sentimen Pengaduan</h3>
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Tiket</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Sentimen</th>
            <th>Urgensi</th>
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
            <td>{{ $p->ai_sentimen }}</td>
            <td>{{ $p->ai_urgensi }}</td>
            <td>{{ $p->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
