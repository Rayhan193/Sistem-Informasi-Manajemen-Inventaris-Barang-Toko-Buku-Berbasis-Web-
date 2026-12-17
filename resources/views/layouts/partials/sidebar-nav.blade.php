<nav class="nav flex-column">
    <div class="sidebar-heading">Menu Utama</div>
    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('buku.index') }}" class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
        <i class="bi bi-journal-bookmark"></i>
        <span>{{ auth()->user()->isAdmin() ? 'Data Buku' : 'Katalog Buku' }}</span>
    </a>

    @if (auth()->user()->isAdmin())
        <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>Kategori &amp; Rak</span>
        </a>
    @endif

    <div class="sidebar-heading">Sirkulasi Stok</div>
    <a href="{{ route('transaksi-masuk.index') }}" class="nav-link {{ request()->routeIs('transaksi-masuk.*') ? 'active' : '' }}">
        <i class="bi bi-box-arrow-in-down"></i>
        <span>Barang Masuk</span>
    </a>
    <a href="{{ route('transaksi-keluar.index') }}" class="nav-link {{ request()->routeIs('transaksi-keluar.*') ? 'active' : '' }}">
        <i class="bi bi-box-arrow-up"></i>
        <span>Barang Keluar</span>
    </a>

    @if (auth()->user()->isAdmin())
        <div class="sidebar-heading">Manajerial</div>
        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan Stok</span>
        </a>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Manajemen User</span>
        </a>
    @endif
</nav>
