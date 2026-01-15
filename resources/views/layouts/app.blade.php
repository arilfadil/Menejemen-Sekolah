<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel Sekolah')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

   <style>
   :root {
    --primary: #4361ee;
    --secondary: #3a0ca3;
    --sidebar-width: 260px;
    --navbar-height: 72px;
}

/* ===== RESET ===== */
* {
    box-sizing: border-box;
}

html, body {
    height: 100%;
    margin: 0;
    overflow: hidden; /* BODY TIDAK SCROLL */
}

body {
    background: #f8fafc;
    font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
}

/* ===== NAVBAR ===== */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: var(--navbar-height);
    background: linear-gradient(180deg, #1e293b, #0f172a);
    border-bottom: 1px solid rgba(255,255,255,.06);
    z-index: 1100;
}

/* ===== SIDEBAR ===== */
.sidebar {
    position: fixed;
    top: var(--navbar-height);
    left: 0;
    width: var(--sidebar-width);
    height: calc(100vh - var(--navbar-height));
    background: linear-gradient(180deg, #1e293b, #0f172a);
    z-index: 1090;
    overflow: hidden; /* ⛔ jangan scroll di sini */
}

/* ===== SIDEBAR CONTENT (SCROLL DI SINI) ===== */
.sidebar-content {
    height: 100%;
    overflow-y: auto;
    padding-bottom: 4rem; /* 🔥 extra space agar EXPORT TIDAK KETUTUP */
    -webkit-overflow-scrolling: touch;
    overscroll-behavior: contain;
}

/* SCROLLBAR (DESKTOP) */
.sidebar-content::-webkit-scrollbar {
    width: 6px;
}
.sidebar-content::-webkit-scrollbar-track {
    background: transparent;
}
.sidebar-content::-webkit-scrollbar-thumb {
    background-color: #64748b;
    border-radius: 6px;
}

/* ===== SIDEBAR LINK ===== */
.sidebar .nav-link {
    color: #cbd5e1;
    margin: .25rem .75rem;
    padding: .75rem 1rem;
    border-radius: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
    transition: all .15s ease-in-out;
}

.sidebar .nav-link i {
    width: 20px;
    text-align: center;
    margin-right: .5rem;
}

.sidebar .nav-link.active,
.sidebar .nav-link:hover {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: #fff;
}

/* ===== CONTENT ===== */
.main-content {
    margin-left: var(--sidebar-width);
    margin-top: var(--navbar-height);
    height: calc(100vh - var(--navbar-height));
    overflow-y: auto; /* CONTENT BOLEH SCROLL */
    padding: 1.5rem;
}

/* ===== OVERLAY (MOBILE) ===== */
#sidebarOverlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.45);
    z-index: 1080;
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {

    .sidebar {
        transform: translateX(-100%);
        transition: transform .3s ease-in-out;
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .main-content {
        margin-left: 0;
        height: calc(100vh - var(--navbar-height));
    }
}

</style>


    @stack('styles')
</head>
<body>

<!-- OVERLAY -->
<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:1040"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-dark fixed-top">
    <div class="container-fluid">
        <button id="menuBtn" class="btn btn-outline-light d-md-none">
            <i class="fas fa-bars"></i>
        </button>

        <a class="navbar-brand fw-bold ms-2" href="{{ route('dashboard') }}">
            <i class="fas fa-school"></i> Menejemen Sekolah
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</nav>

<!-- SIDEBAR -->
<<aside class="sidebar bg-dark text-white" id="sidebar" style="width:260px;">
    <div class="sidebar-content">
        <ul class="nav flex-column pt-3">

            {{-- DASHBOARD --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-primary' : '' }}"
                   href="{{ route('dashboard') }}">
                    <i class="fas fa-chart-line me-2"></i> Dashboard
                </a>
            </li>

            {{-- MASTER DATA --}}
            <li class="nav-item mt-3">
                <span class="text-uppercase text-secondary px-3 small">Master Data</span>
            </li>

            {{-- SISWA --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('siswa.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('siswa.index') }}">
                    <i class="fas fa-users me-2"></i> Siswa
                </a>
            </li>

            {{-- KELAS --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('kelas.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('kelas.index') }}">
                    <i class="fas fa-chalkboard me-2"></i> Kelas
                </a>
            </li>

            {{-- MAPEL --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('mapel.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('mapel.index') }}">
                    <i class="fas fa-book me-2"></i> Mata Pelajaran
                </a>
            </li>

            {{-- JAM --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('jam.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('jam.index') }}">
                    <i class="fas fa-clock me-2"></i> Jam Pelajaran
                </a>
            </li>

            {{-- JADWAL --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('jadwal.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('jadwal.index') }}">
                    <i class="fas fa-calendar-alt me-2"></i> Jadwal Kelas
                </a>
            </li>
            {{-- ABSENSI --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('absen.*') ? 'active bg-primary' : '' }}"
                href="{{ route('absen.index') }}">
                    <i class="fas fa-user-check me-2"></i> Absensi
                </a>
            </li>


            {{-- POIN --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('poin.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('poin.index') }}">
                    <i class="fas fa-star me-2"></i> Poin Siswa
                </a>
            </li>

            {{-- PRESTASI --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('prestasi.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('prestasi.index') }}">
                    <i class="fas fa-trophy me-2"></i> Prestasi
                </a>
            </li>

            {{-- PELANGGARAN --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('pelanggaran.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('pelanggaran.index') }}">
                    <i class="fas fa-exclamation-triangle me-2"></i> Pelanggaran
                </a>
            </li>

            {{-- LAPORAN --}}
            <li class="nav-item mt-3">
                <span class="text-uppercase text-secondary px-3 small">Laporan</span>
            </li>

            {{-- REKAP --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('rekap-poin.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('rekap-poin.index') }}">
                    <i class="fas fa-list me-2"></i> Rekap Total Poin
                </a>
            </li>

            {{-- EXPORT --}}
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('export.*') ? 'active bg-primary' : '' }}"
                   href="{{ route('export.index') }}">
                    <i class="fas fa-file-export me-2"></i> Ekspor Data
                </a>
            </li>

        </ul>
    </div>
</aside>



<!-- CONTENT -->
<main class="main-content">
   

    @yield('content')
</main>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.style.display = sidebar.classList.contains('show')
                ? 'block'
                : 'none';
        });
    }

    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        });
    }

    // Auto close sidebar saat resize ke desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        }
    });
</script>



@stack('scripts')
</body>
</html>
