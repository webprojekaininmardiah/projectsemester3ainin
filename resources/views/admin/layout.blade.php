<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Woodley Wash - @yield('title')</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        .sidebar {
            width: 240px;
            min-height: calc(100vh - 56px);
            background-color: #2f353b;
        }
        .sidebar .nav-link {
            color: #e9ecef;
            padding: 10px 20px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #3f474e;
            color: #ffffff;
            font-weight: 600;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-white">

    <!-- Navbar Atas Biru Muda -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info px-4 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-dark" href="{{ route('admin.dashboard') }}">Woodley Wash</a>
            
            <div class="ms-auto d-flex align-items-center">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-dark me-3 small">Dashboard</a>
                
                <!-- Dropdown Administrator -->
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-dark fw-semibold small" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Administrator
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <span class="dropdown-item-text text-muted small">
                                {{ session('admin_email', 'admin@woodley.com') }}
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item small">logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Bagian Tengah: Sidebar + Konten Utama -->
    <div class="d-flex flex-grow-1">
        <!-- Sidebar Kiri -->
        <aside class="sidebar py-3 flex-shrink-0">
            <h5 class="text-white fw-bold px-3 mb-3">Admin Menu</h5>
                                   <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}" href="{{ route('admin.layanan.index') }}">
                        Data Layanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}" href="{{ route('admin.artikel.index') }}">
                        Data Artikel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}" href="{{ route('admin.profil.index') }}">
                        Profil Perusahaan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">
                        Data Galeri
                    </a>
                </li>
            </ul>


        </aside>

        <!-- Konten Utama -->
        <main class="flex-grow-1 p-4">
            @yield('content')
        </main>
    </div>

    <!-- Footer Bawah -->
    <footer class="bg-light text-center py-3 border-top mt-auto">
        <small class="text-muted">&copy; 2026 Woodley Wash. All rights reserved.</small>
    </footer>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
