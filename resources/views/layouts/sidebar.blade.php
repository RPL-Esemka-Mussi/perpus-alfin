<div id="sidebar" class="sidebar">
    <div class="text-center py-4">
        <h4 class="d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-book-half"></i>
            <span class="menu-text">Perpustakaan</span>
        </h4>
    </div>
    <ul class="nav flex-column mt-4 px-2">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door me-2"></i> <span class="menu-text">Dashboard</span>
            </a>
        </li>
        @php $role = Auth::user()->role; @endphp

        @if($role === 'admin')
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill me-2"></i> <span class="menu-text">User</span>
                </a>
            </li>
        @endif

        @if(in_array($role, ['admin', 'petugas']))
            <li class="nav-item">
                <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <i class="bi bi-book me-2"></i> <span class="menu-text">Buku</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags me-2"></i> <span class="menu-text">Kategori</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> <span class="menu-text">Siswa</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pinjaman.index') }}" class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right me-2"></i> <span class="menu-text">Peminjaman</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text me-2"></i> <span class="menu-text">Laporan</span>
                </a>
            </li>
        @endif

        <li class="nav-item">
            <a href="{{ route('profile') }}" class="nav-link">
                <i class="bi bi-person-circle me-2"></i> <span class="menu-text">Profil</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-2"></i> <span class="menu-text">Logout</span>
            </a>
        </li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
    </ul>
</div>

<!-- Tombol Toggle di dalam app.blade.php -->
<button id="toggleBtn" class="toggle-btn">
    <i class="bi bi-chevron-left"></i>
</button>

<!-- Script di dalam app.blade.php -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
            toggleBtn.querySelector('i').classList.toggle('bi-chevron-left');
            toggleBtn.querySelector('i').classList.toggle('bi-chevron-right');
            toggleBtn.style.left = sidebar.classList.contains('collapsed') ? '80px' : '260px';
        });
    });
</script>

<!-- Style di dalam app.blade.php -->
<style>
    #sidebar {
        transition: width 0.3s;
    }
    #sidebar.collapsed {
        width: 70px;
    }
    .main-content.collapsed {
        margin-left: 70px;
    }
    .toggle-btn {
        left: 260px;
    }
</style>