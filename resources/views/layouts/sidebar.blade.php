<aside class="sidebar vh-100 position-fixed top-0 start-0 bg-white p-3 shadow-sm" style="width:250px; z-index:1020;">

    <!-- Tombol Close untuk layar kecil -->
    <div class="d-flex justify-content-between">
        <div>

        </div>
        <div>
            <button class="btn btn-light mb-3 d-md-none" id="closeSidebar">
                <i class="fa fa-times"></i>
            </button>
        </div>
    </div>


    <nav class="sidebar-nav">
        <ul id="sidebarnav" class="list-unstyled">
            <li class="nav-small-cap text-muted mb-2">
                <span class="hide-menu">Dashboard</span>
            </li>
            <li class="sidebar-item mb-1">
                <a class="sidebar-link d-flex align-items-center gap-3
                   {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                    <i class="fa fa-tachometer"></i> Dashboard
                </a>
            </li>

            <li class="nav-small-cap text-muted mb-2">
                <span class="hide-menu">Transaksi</span>
            </li>

            <li class="sidebar-item mb-1">
                <a class="sidebar-link d-flex align-items-center gap-3
                   {{ request()->is('pesanan*') ? 'active' : '' }}" href="{{ url('/pesanan') }}">
                    <i class="fa fa-shopping-cart"></i> Pesanan
                </a>
            </li>
            <li class="sidebar-item mb-1">
                <a class="sidebar-link d-flex align-items-center gap-3
                   {{ request()->is('list_pesanan*') ? 'active' : '' }}" href="{{ url('/list_pesanan') }}">
                    <i class="fa fa-receipt"></i> List Pesanan
                </a>
            </li>
            <li class="nav-small-cap text-muted mb-2">
                <span class="hide-menu">Master</span>
            </li>

            <li class="sidebar-item mb-1">
                <a class="sidebar-link d-flex align-items-center gap-3
                   {{ request()->is('menu*') ? 'active' : '' }}" href="{{ url('/menu') }}">
                    <i class="fa fa-cutlery"></i>
                    <span class="hide-menu">Menu</span>
                </a>
            </li>

            <li class="sidebar-item mb-1">
                <a class="sidebar-link d-flex align-items-center gap-3
                   {{ request()->is('harga*') ? 'active' : '' }}" href="{{ url('/harga') }}">
                    <i class="fa fa-tag"></i>
                    <span class="hide-menu">Harga</span>
                </a>
            </li>

            <li class="sidebar-item mb-1">
                <a class="sidebar-link d-flex align-items-center gap-3
                   {{ request()->is('stok*') ? 'active' : '' }}" href="{{ url('/stok') }}">
                    <i class="fa fa-archive"></i>
                    <span class="hide-menu">Stok</span>
                </a>
            </li>

            <li class="mt-3">
                <hr>
            </li>
        </ul>
    </nav>
</aside>