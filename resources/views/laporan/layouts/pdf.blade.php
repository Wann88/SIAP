<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 10px; }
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
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 15%; text-align: center; border: none; vertical-align: middle;">
                    <!-- Placeholder: Anda bisa meletakkan file logo-banjarmasin.png nanti di folder public/images/ -->
                    @if(file_exists(public_path('images/logo-banjarmasin.png')))
                        <img src="{{ public_path('images/logo-banjarmasin.png') }}" alt="Logo" style="width: 80px; max-height: 90px;">
                    @else
                        <!-- Kotak kosong sementara jika logo belum ada -->
                        <div style="width: 80px; height: 85px; border: 1px dashed #999; margin: 0 auto; display:flex; align-items:center; justify-content:center; color:#999; font-size:10px;">LOGO</div>
                    @endif
                </td>
                <td style="width: 85%; text-align: center; border: none; vertical-align: middle;">
                    <h2 style="margin: 0; font-family: 'Times New Roman', Times, serif; font-size: 22px; font-weight: bold; letter-spacing: 0.5px;">DEWAN PERWAKILAN RAKYAT DAERAH</h2>
                    <h2 style="margin: 4px 0; font-family: 'Times New Roman', Times, serif; font-size: 22px; font-weight: bold; letter-spacing: 0.5px;">KOTA BANJARMASIN</h2>
                    <p style="margin: 0; font-family: 'Times New Roman', Times, serif; font-size: 14px;">Jl. Lambung Mangkurat No.18, Kertak Baru Ilir, Kec. Banjarmasin Tengah</p>
                </td>
            </tr>
        </table>
        <!-- Garis tebal di bawah kop -->
        <hr style="border: none; border-top: 3px solid #000; margin-top: 15px; margin-bottom: 20px;">
    </div>

    <!-- Judul Laporan -->
    <div style="text-align: center; margin-bottom: 25px;">
        <h3 style="margin: 0; text-transform: uppercase; font-size: 15px; text-decoration: underline; font-family: 'Times New Roman', Times, serif; font-weight: bold;">{{ strtoupper($title) }}</h3>
        <p style="margin: 5px 0 0; font-size: 13px; color: #444; font-family: 'Times New Roman', Times, serif;">Periode: {{ $dari }} s/d {{ $sampai }}</p>
    </div>

    <!-- Konten Tabel Utama Laporan -->
    @yield('pdf_content')

    <!-- Blok Tanda Tangan (Signature) -->
    <table style="width: 100%; border: none; margin-top: 50px;">
        <tr>
            <td style="width: 60%; border: none;"></td>
            <td style="width: 40%; text-align: center; border: none; font-family: 'Times New Roman', Times, serif; font-size: 13px;">
                <p style="margin: 0 0 10px 0;">Banjarmasin, {{ now()->format('d F Y') }}</p>
                <p style="margin: 0 0 70px 0; font-weight: bold;">ADMINISTRATOR</p>
                <p style="margin: 0; font-weight: bold; text-decoration: underline;">{{ auth()->user()->name ?? 'Nisa' }}</p>
                <p style="margin: 0;">NIP. 199912302023042004</p>
            </td>
        </tr>
    </table>
</body>
</html>
