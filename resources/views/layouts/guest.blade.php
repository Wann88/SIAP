<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIAP-DPRD Kota Banjarmasin — Sistem Aspirasi dan Pengaduan untuk transparansi dan pelayanan publik.">
    <title>@yield('title', 'SIAP-DPRD') — DPRD Kota Banjarmasin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', system-ui, sans-serif; background: #f0f4f8; color: #1e293b; min-height: 100vh; }

        /* ===== NAVIGATION ===== */
        .navbar { background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%); padding: 0; box-shadow: 0 4px 20px rgba(30, 58, 138, 0.3); position: sticky; top: 0; z-index: 50; }
        .nav-container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; justify-content: space-between; height: 70px; }
        .nav-brand { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: white; }
        .nav-brand-icon { width: 42px; height: 42px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; backdrop-filter: blur(10px); }
        .nav-brand-text h1 { font-size: 1.15rem; font-weight: 800; letter-spacing: -0.5px; }
        .nav-brand-text p { font-size: 0.65rem; opacity: 0.8; letter-spacing: 0.5px; text-transform: uppercase; }
        .nav-links { display: flex; align-items: center; gap: 0.25rem; }
        .nav-link { color: rgba(255,255,255,0.85); text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-cta { background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 0.5rem 1.25rem; border-radius: 8px; font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: all 0.2s; backdrop-filter: blur(10px); }
        .nav-cta:hover { background: white; color: #1e40af; }

        .hamburger { display: none; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; }

        /* ===== HERO / PAGE HEADER ===== */
        .page-hero { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 3rem 1.5rem 2rem; color: white; text-align: center; }
        .page-hero h2 { font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem; }
        .page-hero p { opacity: 0.85; max-width: 600px; margin: 0 auto; }

        /* ===== CONTAINER ===== */
        .container { max-width: 1280px; margin: 0 auto; padding: 2rem 1.5rem; }

        /* ===== CARDS ===== */
        .card { background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04); border: 1px solid #e2e8f0; transition: all 0.3s; }
        .card:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.08); transform: translateY(-2px); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .card-title { font-size: 1rem; font-weight: 700; color: #1e293b; }

        /* ===== STAT CARDS ===== */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 2rem; }
        .stat-card { background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; }
        .stat-icon.green { background: #dcfce7; color: #16a34a; }
        .stat-icon.yellow { background: #fef3c7; color: #d97706; }
        .stat-icon.red { background: #fee2e2; color: #dc2626; }
        .stat-icon.purple { background: #f3e8ff; color: #9333ea; }
        .stat-info h3 { font-size: 1.75rem; font-weight: 800; color: #1e293b; line-height: 1; }
        .stat-info p { font-size: 0.8rem; color: #64748b; margin-top: 0.25rem; }

        /* ===== GRID LAYOUTS ===== */
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }

        /* ===== TABLES ===== */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        th { background: #f8fafc; padding: 0.75rem 1rem; text-align: left; font-weight: 600; color: #475569; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
        td { padding: 0.75rem 1rem; border-bottom: 1px solid #f1f5f9; color: #334155; }
        tr:hover td { background: #f8fafc; }

        /* ===== BADGES ===== */
        .badge { padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-purple { background: #f3e8ff; color: #6b21a8; }
        .badge-orange { background: #ffedd5; color: #9a3412; }
        .badge-gray { background: #f1f5f9; color: #475569; }

        /* ===== BUTTONS ===== */
        .btn { padding: 0.6rem 1.25rem; border-radius: 10px; font-size: 0.875rem; font-weight: 600; border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
        .btn-success { background: #16a34a; color: white; }
        .btn-success:hover { background: #15803d; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline { background: transparent; border: 2px solid #e2e8f0; color: #475569; }
        .btn-outline:hover { border-color: #2563eb; color: #2563eb; }
        .btn-sm { padding: 0.4rem 0.85rem; font-size: 0.8rem; }
        .btn-white { background: white; color: #1e293b; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .btn-white:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        /* ===== FORMS ===== */
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 0.65rem 1rem; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 0.9rem; font-family: inherit; transition: all 0.2s; background: white; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-textarea { resize: vertical; min-height: 100px; }
        .form-error { color: #dc2626; font-size: 0.8rem; margin-top: 0.25rem; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }

        /* ===== ALERTS ===== */
        .alert { padding: 1rem 1.25rem; border-radius: 12px; font-size: 0.9rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }

        /* ===== TIMELINE ===== */
        .timeline { position: relative; padding-left: 2rem; }
        .timeline::before { content: ''; position: absolute; left: 0.5rem; top: 0; bottom: 0; width: 2px; background: #e2e8f0; }
        .timeline-item { position: relative; padding-bottom: 1.5rem; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-dot { position: absolute; left: -1.75rem; top: 0.25rem; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 0 2px #2563eb; }
        .timeline-dot.active { background: #2563eb; }
        .timeline-dot.pending { background: #e2e8f0; box-shadow: 0 0 0 2px #94a3b8; }
        .timeline-content h4 { font-size: 0.9rem; font-weight: 600; color: #1e293b; }
        .timeline-content p { font-size: 0.8rem; color: #64748b; margin-top: 0.15rem; }

        /* ===== MEMBER CARDS ===== */
        .member-card { text-align: center; padding: 2rem 1.5rem; }
        .member-avatar { width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #7c3aed); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: 700; margin: 0 auto 1rem; }
        .member-name { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
        .member-detail { font-size: 0.8rem; color: #64748b; }
        .member-score { display: inline-block; background: linear-gradient(135deg, #2563eb, #7c3aed); color: white; padding: 0.35rem 1rem; border-radius: 999px; font-size: 0.85rem; font-weight: 700; margin-top: 0.75rem; }

        /* ===== FOOTER ===== */
        footer { background: #1e293b; color: #94a3b8; padding: 2rem 1.5rem; text-align: center; margin-top: 3rem; }
        footer p { font-size: 0.85rem; }
        footer a { color: #60a5fa; text-decoration: none; }
        footer a:hover { text-decoration: underline; }

        /* ===== PAGINATION ===== */
        .pagination { display: flex; gap: 0.25rem; justify-content: center; margin-top: 1.5rem; }
        .pagination a, .pagination span { padding: 0.5rem 0.85rem; border-radius: 8px; font-size: 0.85rem; text-decoration: none; color: #475569; background: white; border: 1px solid #e2e8f0; }
        .pagination .active span { background: #2563eb; color: white; border-color: #2563eb; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hamburger { display: block; }
            .grid-2, .grid-3, .grid-4, .form-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr; }
            .page-hero h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ route('beranda') }}" class="nav-brand">
                <div class="nav-brand-icon">SIAP</div>
                <div class="nav-brand-text">
                    <h1>SIAP-DPRD</h1>
                    <p>Kota Banjarmasin</p>
                </div>
            </a>
            <div class="nav-links" id="navLinks">
                <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('profil-anggota.index') }}" class="nav-link {{ request()->routeIs('profil-anggota.*') ? 'active' : '' }}">Anggota DPRD</a>
                <a href="{{ route('pengaduan.tracking') }}" class="nav-link {{ request()->routeIs('pengaduan.tracking') ? 'active' : '' }}">Cek Pengaduan</a>
                <a href="{{ route('kalender') }}" class="nav-link {{ request()->routeIs('kalender') ? 'active' : '' }}">Kalender</a>
                @auth
                    <a href="{{ match(auth()->user()->role) { 'admin' => route('admin.dashboard'), 'staf' => route('staf.dashboard'), 'anggota' => route('anggota.dashboard') } }}" class="nav-link">Dashboard</a>
                @endauth
                <a href="{{ route('pengaduan.create') }}" class="nav-cta">📝 Lapor Pengaduan</a>
                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-link" style="border:none;background:none;cursor:pointer;color:rgba(255,255,255,0.85);font:inherit;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                @endauth
            </div>
            <button class="hamburger" onclick="document.getElementById('navLinks').style.display = document.getElementById('navLinks').style.display === 'flex' ? 'none' : 'flex'">☰</button>
        </div>
    </nav>

    {{-- ALERTS --}}
    <div class="container" style="padding-top: 1rem; padding-bottom: 0;">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <div>
                    <strong>Terdapat kesalahan:</strong>
                    <ul style="margin-top: 0.5rem; padding-left: 1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>

    {{-- CONTENT --}}
    @yield('content')

    {{-- FOOTER MASA KINI --}}
    <footer style="background-color: #2c3e50; color: #ecf0f1; padding: 4rem 1rem 2rem; margin-top: 4rem;">
        <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 3rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 3rem; margin-bottom: 2rem;">
            
            {{-- Tentang --}}
            <div>
                <h3 style="color: #fff; margin-bottom: 1.5rem; font-size: 1.2rem; font-weight: bold; position: relative;">
                    SIAP-DPRD
                    <div style="position: absolute; bottom: -8px; left: 0; width: 40px; height: 3px; background: #3498db; border-radius: 2px;"></div>
                </h3>
                <p style="color: #bdc3c7; line-height: 1.6; font-size: 0.95rem;">
                    Sistem Aspirasi dan Pengaduan (SIAP) adalah platform resmi DPRD Kota Banjarmasin untuk menjembatani suara masyarakat dengan para wakil rakyat secara transparan, responsif, dan terpercaya.
                </p>
            </div>

            {{-- Kontak Kami --}}
            <div>
                <h3 style="color: #fff; margin-bottom: 1.5rem; font-size: 1.2rem; font-weight: bold; position: relative;">
                    Hubungi Kami
                    <div style="position: absolute; bottom: -8px; left: 0; width: 40px; height: 3px; background: #3498db; border-radius: 2px;"></div>
                </h3>
                <ul style="list-style: none; padding: 0; margin: 0; color: #bdc3c7; font-size: 0.95rem;">
                    <li style="display: flex; align-items: flex-start; margin-bottom: 1rem;">
                        <span style="margin-right: 10px; font-size: 1.1rem;">📍</span>
                        <span style="line-height: 1.5;">Jl. Lambung Mangkurat No.18, Kertak Baru Ilir, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan 70111</span>
                    </li>
                    <li style="display: flex; align-items: center; margin-bottom: 1rem;">
                        <span style="margin-right: 10px; font-size: 1.1rem;">📞</span>
                        <span>(0511) 3354436</span>
                    </li>
                    <li style="display: flex; align-items: center; margin-bottom: 1rem;">
                        <span style="margin-right: 10px; font-size: 1.1rem;">✉️</span>
                        <span>aspirasi@dprd-banjarmasin.go.id</span>
                    </li>
                </ul>
            </div>

            {{-- Jam Operasional --}}
            <div>
                <h3 style="color: #fff; margin-bottom: 1.5rem; font-size: 1.2rem; font-weight: bold; position: relative;">
                    Jam Operasional & Layanan
                    <div style="position: absolute; bottom: -8px; left: 0; width: 40px; height: 3px; background: #e74c3c; border-radius: 2px;"></div>
                </h3>
                <ul style="list-style: none; padding: 0; margin: 0; color: #bdc3c7; font-size: 0.95rem;">
                    <li style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(255,255,255,0.2); padding-bottom: 0.5rem; margin-bottom: 0.5rem;">
                        <span>Senin - Kamis:</span>
                        <span style="color: #fff;">08:00 - 16:00 WITA</span>
                    </li>
                    <li style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(255,255,255,0.2); padding-bottom: 0.5rem; margin-bottom: 0.5rem;">
                        <span>Jumat:</span>
                        <span style="color: #fff;">08:00 - 11:30 WITA</span>
                    </li>
                    <li style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Sabtu & Minggu:</span>
                        <span style="color: #e74c3c; font-weight: bold;">Tutup</span>
                    </li>
                    <li style="margin-top: 1rem; font-size: 0.85rem; color: #95a5a6; font-style: italic;">
                        * Layanan pelaporan online SIAP beroperasi 24/7.
                    </li>
                </ul>
            </div>

        </div>
        <div class="container" style="text-align: center; color: #7f8c8d; font-size: 0.9rem;">
            <p>&copy; {{ date('Y') }} Sekretariat DPRD Kota Banjarmasin. Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.8.0/dist/countUp.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-countup]').forEach(function(el) {
            const target = parseFloat(el.getAttribute('data-countup'));
            if (isNaN(target)) return;
            const decimals = parseInt(el.getAttribute('data-decimals') || '0');
            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const duration = parseFloat(el.getAttribute('data-duration') || '2');
            const counter = new countUp.CountUp(el, target, {
                startVal: 0, duration: duration, decimalPlaces: decimals,
                suffix: suffix, prefix: prefix, useEasing: true,
                useGrouping: true, separator: '.', decimal: ',',
            });
            if (!counter.error) counter.start();
            else el.textContent = prefix + target + suffix;
        });
    });
    </script>
    @yield('scripts')
</body>
</html>
