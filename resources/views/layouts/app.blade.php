<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Cuti Nirmala</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; display: flex; min-height: 100vh; overflow-x: hidden; }
        
        /* --- SIDEBAR STYLES --- */
        .sidebar { width: 250px; background-color: #2c3e50; color: white; display: flex; flex-direction: column; transition: 0.3s ease-in-out; z-index: 1000; }
        .sidebar-header { padding: 20px; text-align: center; background-color: #1a252f; border-bottom: 1px solid #34495e; }
        .sidebar-menu { flex: 1; padding: 20px 0; overflow-y: auto; }
        .sidebar-menu a { display: block; color: #ecf0f1; text-decoration: none; padding: 12px 20px; transition: 0.3s; }
        .sidebar-menu a:hover { background-color: #34495e; border-left: 4px solid #3498db; }
        
        .logout-form { padding: 13px; border-top: 1px solid #34495e; }
        .logout-btn { width: 100%; padding: 10px; background-color: #e74c3c; color: white; border: none; cursor: pointer; border-radius: 4px; transition: 0.3s; }
        .logout-btn:hover { background-color: #c0392b; }

        /* --- MAIN CONTENT STYLES --- */
        .main-content { flex: 1; display: flex; flex-direction: column; width: calc(100% - 250px); transition: 0.3s; }
        .topbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .content-area { padding: 30px; flex: 1; overflow-y: auto; overflow-x: hidden; }
        
        /* Global UI Elements */
        .card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); overflow-x: auto; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb; }

        /* Tombol Menu HP */
        .menu-toggle { display: none; font-size: 24px; background: none; border: none; cursor: pointer; color: #2c3e50; margin-right: 15px; }
        .topbar-left { display: flex; align-items: center; }
        .topbar-right { text-align: right; }

        /* Overlay Gelap di HP */
        .sidebar-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999; }

        /* =========================================
           TAMBAHAN: CSS KHUSUS UNTUK PAGINASI LARAVEL 
           ========================================= */
        nav[aria-label="Pagination Navigation"] ul,
        .pagination {
            display: flex;
            padding-left: 0;
            list-style: none;
            margin: 0;
            border-radius: 0.25rem;
            align-items: center;
        }
        .page-item { margin: 0 3px; }
        .page-link, 
        .page-item span.page-link {
            position: relative;
            display: block;
            padding: 8px 14px;
            color: #3498db;
            background-color: #fff;
            border: 1px solid #dee2e6;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9em;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }
        .page-link:hover {
            color: #2980b9;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }
        .page-item.active .page-link,
        .page-item.active span.page-link {
            z-index: 3;
            color: #fff;
            background-color: #3498db;
            border-color: #3498db;
        }
        .page-item.disabled .page-link,
        .page-item.disabled span.page-link {
            color: #a0aec0;
            pointer-events: none;
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }
        
        /* Tambahan untuk panah prev/next (ikon svgn bawaan tailwind jika muncul) */
        .pagination svg { width: 1.25rem; height: 1.25rem; }
        /* Teks "Showing 1 to 10 of x results" */
        .text-sm.text-gray-700 { font-size: 0.85em; color: #718096; margin-top: 10px; display: block; }
        
        @media (max-width: 768px) {
            .sidebar { position: fixed; top: 0; bottom: 0; left: -250px; }
            .sidebar.active { left: 0; }
            .main-content { width: 100%; }
            .menu-toggle { display: block; }
            .topbar { padding: 15px; flex-direction: column; align-items: flex-start; gap: 10px; }
            .content-area { padding: 15px; }
            .topbar-right { font-size: 0.85em; color: #7f8c8d; }
            .sidebar-overlay.active { display: block; }
            table th, table td { white-space: nowrap; }
            
            /* Sembunyikan tulisan hasil di HP agar paginasi rapi */
            .hidden.sm\:flex-1 { display: none !important; }
            .pagination { flex-wrap: wrap; justify-content: center; gap: 5px; margin-top: 10px;}
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>HRD Nirmala</h3>
            <small>{{ Auth::user()->unit_kerja }}</small>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('profile.index') }}">Profil Saya</a>
            <a href="{{ route('cuti.create') }}">Pengajuan Cuti Baru</a>
            <a href="{{ route('cuti.riwayat') }}">Riwayat Cuti Saya</a>
            <a href="{{ route('dokumen.index') }}">Dokumen Saya</a>

            @if(Auth::user()->role !== 'staff')
                <a href="{{ route('cuti.index') }}">Daftar Persetujuan Cuti</a>
            @endif

            @if(in_array(Auth::user()->role, ['sdm', 'super_admin']))
                <a href="{{ route('user.index') }}">Manajemen Pegawai (User)</a>
                <a href="{{ route('penilaian.laporan_sdm') }}" class="nav-link">
                    Laporan Penilaian Kinerja
                </a>
            @endif

            @if(Auth::user()->bawahan()->count() > 0)
            <a href="{{ route('penilaian.bawahan') }}" class="nav-link">
               Penilaian Staf / Bawahan Saya
            </a>
            @endif
        </div>

        <div class="logout-form">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="toggleSidebar()">&#9776;</button>
                <div>
                    <strong>Halo, {{ Auth::user()->name }}</strong> 
                    <span style="color: #7f8c8d; font-size: 0.9em;">(Role: {{ ucfirst(Auth::user()->role) }})</span>
                </div>
            </div>
            <div class="topbar-right">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="content-area">
            @yield('content') 
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }
    </script>
</body>
</html>