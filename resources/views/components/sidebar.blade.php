<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ route('app.dashboard') }}">BPBD Kab. Tapin</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="{{ route('app.dashboard') }}">BKT</a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Dashboard Admin</li>

            <li class="nav-item dropdown">
                <a href="#" class="nav-link has-dropdown"><i
                        class="fa-solid fa-igloo"></i><span>Dashboard</span></a>
                <ul class="dropdown-menu">
                    <li class='{{ request()->routeIs('app.dashboard') ? 'active' : '' }}'>
                        <a class="nav-link" href="{{ route('app.dashboard') }}">BPBD Kab. Tapin Dashboard</a>
                    </li>

                </ul>
            </li>

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-building"></i><span>Company
                            Profile</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('company-profiles.index') }}">Company Profile</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-users-line"></i><span>All
                            Pengguna</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('user.index') }}">List Pengguna</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i
                            class="fa-solid fa-mountain-city"></i><span>Kecamatan</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('subdistricts.index') }}">Lihat Kecamatan</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i
                            class="fa-solid fa-map-location-dot"></i><span>Desa / Kelurahan</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('villages.index') }}">Lihat Desa / Kelurahan</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i
                            class="fa-brands fa-squarespace"></i><span>Banners</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('banners.index') }}">Banners</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-brands fa-whatsapp"></i><span>Nomor
                            Penting</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('important-number.index') }}">Nomor Penting</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-newspaper"></i><span>Informasi
                            Bencana</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('disaster-news.index') }}">Informasi Bencana</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-book"></i><span>Saku
                            Books</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('saku-book.index') }}">Saku Books</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-layer-group"></i><span>Bencana
                            Kategori</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('disaster-categories.index') }}">Bencana Kategori</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i
                            class="fa-solid fa-triangle-exclamation"></i><span>Peringatan Dini</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('early-warning.index') }}">Peringatan Bencana </a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-flag"></i><span>Disaster
                            Report</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('disaster-reports.index') }}">Disaster Report</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (auth()->user()->roles === 'super_admin' || auth()->user()->roles === 'admin')
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-truck-medical"></i><span>Field
                            Assignment</span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="nav-link" href="{{ route('field-assignments.index') }}">Field Assignment</a>
                        </li>
                    </ul>
                </li>
            @endif

    </aside>
</div>
