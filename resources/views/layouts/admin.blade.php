<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — Rekam Medis SI UNPAM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-shell">
        {{-- Sidebar --}}
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand d-flex align-items-center gap-2">
                <span class="brand-badge">
                    <i class="bi bi-heart-pulse-fill"></i>
                </span>
                <div>
                    <div class="fw-bold text-white lh-1">MedCare</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">SI UNPAM &bull; Admin</small>
                </div>
            </div>

            <div class="p-3 flex-grow-1">
                <div class="text-uppercase text-white-50 fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                    Menu Utama
                </div>
                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('rekam-medis.index') }}"
                       class="nav-link {{ request()->routeIs('rekam-medis.index', 'rekam-medis.show', 'rekam-medis.edit') ? 'active' : '' }}">
                        <i class="bi bi-clipboard2-pulse"></i>
                        <span>Data Rekam Medis</span>
                    </a>
                    <a href="{{ route('rekam-medis.create') }}"
                       class="nav-link {{ request()->routeIs('rekam-medis.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Data Pasien</span>
                    </a>
                </nav>

                <div class="text-uppercase text-white-50 fw-semibold px-2 mt-4 mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                    Lainnya
                </div>
                <nav class="nav flex-column">
                    <a href="{{ route('rekam-medis.export-pdf') }}" class="nav-link">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <span>Export Laporan PDF</span>
                    </a>
                    <a href="{{ route('profil.edit') }}"
                       class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                        <i class="bi bi-person-circle"></i>
                        <span>Profil Admin</span>
                    </a>
                    <a href="{{ route('home') }}" class="nav-link" target="_blank">
                        <i class="bi bi-globe2"></i>
                        <span>Halaman Publik</span>
                    </a>
                </nav>
            </div>

            <div class="p-3 border-top border-white border-opacity-10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Wrapper --}}
        <div class="admin-main">
            {{-- Top Navbar --}}
            <header class="admin-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary d-lg-none" type="button" id="sidebarToggleBtn" aria-label="Toggle menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h5 class="fw-bold mb-0">@yield('page-title', 'Dashboard')</h5>
                        <small class="text-muted d-none d-sm-inline">@yield('page-subtitle', 'Panel Administrasi Rekam Medis Pasien')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('profil.edit') }}"
                       class="d-none d-md-flex align-items-center gap-2 surface-box px-3 py-1 rounded-pill text-decoration-none text-dark"
                       title="Pengaturan Profil Admin">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="rounded-circle"
                                 style="width: 26px; height: 26px; object-fit: cover;">
                        @else
                            <i class="bi bi-person-circle text-teal fs-5"></i>
                        @endif
                        <span class="small fw-semibold">{{ auth()->user()->name }}</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            {{-- Content --}}
            <main class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="admin-footer text-center">
                <div>&copy; 2026 MedCare &mdash; Sistem Informasi Rekam Medis Pasien.</div>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
