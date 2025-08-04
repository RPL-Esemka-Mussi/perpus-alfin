{{-- <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-book-half"></i> Perpustakaan
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                   <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="masterDropdown" role="button" data-bs-toggle="dropdown">
                Master Data
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('books.index') }}">Buku</a></li>
                <li><a class="dropdown-item" href="{{ route('categories.index') }}">Kategori</a></li>
            </ul>
        </li>

        <li class="nav-item">
                <a class="nav-link" href="{{ route('students.index') }}">Siswa</a>
            </li>
                                @php
                        $user = Auth::user();
                    @endphp

                    @if ($user && $user->role === 'admin')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-gear"></i> Manajemen User
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('users.index') }}">
                                    <i class="bi bi-person-lines-fill"></i> Daftar User
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('users.create') }}">
                                    <i class="bi bi-person-plus"></i> Tambah User
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif

            <li class="nav-item">
                <a class="nav-link" href="{{ route('pinjaman.index') }}">Peminjaman & Pengembalian</a>
            </li>
                                        <li class="nav-item">

                     <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
            <i class="bi bi-file-earmark-text"></i> Laporan
        </a>
    </li>
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                      <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="bi bi-person-circle me-2"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>

                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav> --}}
