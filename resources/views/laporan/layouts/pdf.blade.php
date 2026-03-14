<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0 0; }
        .meta { margin-bottom: 20px; }
        .meta table { width: 100%; border: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f2f2f2; font-weight: bold; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; border-top: 1px solid #ccc; padding-top: 5px; }
        .badge { padding: 2px 6px; border-radius: 4px; font-size: 10px; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>DPRD KOTA BANJARMASIN</h2>
        <p>Sistem Aspirasi dan Pengaduan (SIAP-DPRD)</p>
        <p style="font-size: 14px; font-weight: bold; margin-top: 10px;">{{ $title }}</p>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td style="border:none; width: 100px;">Periode</td>
                <td style="border:none;">: {{ $dari }} s/d {{ $sampai }}</td>
            </tr>
            <tr>
                <td style="border:none;">Dicetak Pada</td>
                <td style="border:none;">: {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td style="border:none;">Oleh</td>
                <td style="border:none;">: {{ auth()->user()->name }}</td>
            </tr>
        </table>
    </div>

    @yield('pdf_content')

    <div class="footer">
        Dicetak otomatis oleh SIAP-DPRD Kota Banjarmasin &mdash; Halaman 1
    </div>
</body>
</html>
