<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f1f3f6;
            overflow-x: hidden;
        }

        #sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #212529;
            color: #fff;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        #sidebar.collapsed {
            width: 70px;
        }

        #sidebar .nav-link {
            color: #dee2e6;
            padding: 15px 20px;
            display: flex;
            align-items: center;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background: #343a40;
            color: #fff;
        }

        #sidebar .nav-link i {
            margin-right: 10px;
        }

        #sidebar .menu-text {
            transition: opacity 0.3s ease;
        }

        #sidebar.collapsed .menu-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        .main-content.collapsed {
            margin-left: 70px;
        }

        .toggle-btn {
            position: fixed;
            top: 15px;
            left: 260px;
            z-index: 1100;
            background: #fff;
            border: none;
            border-radius: 50%;
            padding: 7px 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: left 0.3s ease;
        }
    </style>
</head>
<body>
    {{-- Sidebar --}}
    <div id="sidebar">
        <div class="text-center py-4">
            <h5 class="m-0"><i class="bi bi-book-half"></i> <span class="menu-text">Perpustakaan</span></h5>
        </div>
        <ul class="nav flex-column mt-4 px-2">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> <span class="menu-text">Dashboard</span>
                </a>
            </li>

            @php $role = Auth::user()->role; @endphp

            @if($role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill"></i> <span class="menu-text">User</span>
                    </a>
                </li>
            @endif

            @if(in_array($role, ['admin', 'petugas']))
                <li class="nav-item">
                    <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                        <i class="bi bi-book"></i> <span class="menu-text">Buku</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> <span class="menu-text">Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> <span class="menu-text">Siswa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pinjaman.index') }}" class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right"></i> <span class="menu-text">Peminjaman</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i> <span class="menu-text">Laporan</span>
                    </a>
                </li>
            @endif

            <li class="nav-item">
                <a href="{{ route('profile') }}" class="nav-link">
                    <i class="bi bi-person-circle"></i> <span class="menu-text">Profil</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> <span class="menu-text">Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
            </li>
        </ul>
    </div>

    {{-- Toggle Sidebar --}}
    <button id="toggleBtn" class="toggle-btn">
        <i class="bi bi-chevron-left"></i>
    </button>

    {{-- Main Content --}}
    <div id="mainContent" class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('toggleBtn');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');

            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');

                if (sidebar.classList.contains('collapsed')) {
                    toggleBtn.innerHTML = '<i class="bi bi-chevron-right"></i>';
                    toggleBtn.style.left = '80px';
                } else {
                    toggleBtn.innerHTML = '<i class="bi bi-chevron-left"></i>';
                    toggleBtn.style.left = '260px';
                }
            });
        });
    </script>
</body>
</html>
