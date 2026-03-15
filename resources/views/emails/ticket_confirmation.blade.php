<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Konfirmasi Pengaduan SIAP-DPRD</title>
    <style>
        body { font-family: 'Inter', Helvetica, Arial, sans-serif; background-color: #f4f7fa; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 30px; text-align: center; color: #ffffff; }
        .content { padding: 40px; color: #334155; line-height: 1.6; }
        .ticket-box { background-color: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 8px; padding: 20px; text-align: center; margin: 25px 0; }
        .ticket-number { font-size: 24px; font-weight: 800; color: #2563eb; letter-spacing: 1px; margin: 10px 0; display: block; }
        .footer { background-color: #f1f5f9; padding: 20px; text-align: center; color: #64748b; font-size: 12px; }
        .btn { display: inline-block; padding: 12px 30px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: 600; margin-top: 10px; }
        .status-badge { display: inline-block; padding: 4px 12px; background-color: #dbeafe; color: #1e40af; border-radius: 9999px; font-size: 12px; font-weight: 600; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">SIAP-DPRD</h1>
            <p style="margin:5px 0 0; opacity: 0.8; font-size: 14px;">Kota Banjarmasin</p>
        </div>
        <div class="content">
            <div class="status-badge">PENERIMAAN LAPORAN</div>
            <h2 style="margin-top:0; color: #1e293b;">Halo, {{ $pengaduan->nama_pelapor }}!</h2>
            <p>Terima kasih telah menggunakan layanan **SIAP-DPRD**. Pengaduan Anda berhasil kami terima dan telah masuk ke dalam sistem untuk ditindaklanjuti.</p>
            
            <div class="ticket-box">
                <span style="font-size: 14px; color: #64748b; text-transform: uppercase; font-weight: 700;">Nomor Tiket Anda</span>
                <span class="ticket-number">{{ $pengaduan->ticket_number }}</span>
                <p style="font-size: 13px; color: #94a3b8; margin: 0;">Simpan nomor tiket ini untuk melacak progres laporan Anda.</p>
            </div>

            <p style="margin-bottom: 5px;">**Detail Laporan:**</p>
            <ul style="padding-left: 20px; margin-top: 0;">
                <li><strong>Judul:</strong> {{ $pengaduan->judul }}</li>
                <li><strong>Kategori (AI):</strong> {{ $pengaduan->ai_kategori ?? '-' }}</li>
                <li><strong>Tanggal:</strong> {{ $pengaduan->created_at->format('d M Y, H:i') }}</li>
            </ul>

            <div style="text-align: center; margin-top: 30px;">
                <p style="font-size: 14px; margin-bottom: 15px;">Anda dapat memantau progres penanganan secara real-time melalui web kami:</p>
                <a href="{{ route('pengaduan.tracking') }}?search={{ $pengaduan->ticket_number }}" class="btn">Pantau Laporan Saya</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} DPRD Kota Banjarmasin. Laporan ini dikirim secara otomatis oleh sistem.</p>
            <p>Jl. Lambung Mangkurat No. 1, Banjarmasin, Kalimantan Selatan.</p>
        </div>
    </div>
</body>
</html>
