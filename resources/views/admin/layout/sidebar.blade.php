<!-- left-sidebar -->
<div class="left-sidebar">
    <!-- LOGO -->
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}" class="logo">
            <span>
                <img src="{{ asset('admin-assets/images/logo-sm.png') }}" alt="logo-small" class="logo-sm">
            </span>
            <span>
                <img src="{{ asset('admin-assets/images/logo.png') }}" alt="logo-large" class="logo-lg logo-light">
                <img src="{{ asset('admin-assets/images/logo-dark.png') }}" alt="logo-large" class="logo-lg logo-dark">
            </span>
        </a>
    </div>

    <div class="sidebar-user-pro media border-end">                    
        <div class="position-relative mx-auto">
            <img src="{{ asset('admin-assets/images/users/user-4.jpg') }}" alt="user" class="rounded-circle thumb-md">
            <span class="online-icon position-absolute end-0"><i class="mdi mdi-record text-success"></i></span>
        </div>
        <div class="media-body ms-2 user-detail align-self-center">
            <h5 class="font-14 m-0 fw-bold">{{ auth()->user()->name ?? 'Admin Galang Dana' }}</h5>  
            <p class="opacity-50 mb-0">{{ auth()->user()->email ?? 'admin@peduli.org' }}</p>          
        </div>                    
    </div>

    <!-- Sidebar Navigation Menu -->
    <div class="menu-content h-100" data-simplebar>
        <div class="menu-body navbar-vertical">
            <div class="collapse navbar-collapse tab-content" id="sidebarCollapse">
                <ul class="navbar-nav tab-pane active" id="Main" role="tabpanel">
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">MENU UTAMA</li>                    
                    
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="ti ti-dashboard menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-label mt-3 text-primary font-12 fw-semibold">MANAJEMEN KAMPANYE</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.campaigns.index') ? 'active' : '' }}" href="{{ route('admin.campaigns.index') }}">
                            <i class="ti ti-heart-handshake menu-icon"></i>
                            <span>Program Donasi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.campaigns.create') ? 'active' : '' }}" href="{{ route('admin.campaigns.create') }}">
                            <i class="ti ti-circle-plus menu-icon"></i>
                            <span>Buat Program Baru</span>
                        </a>
                    </li>

                    <li class="menu-label mt-3 text-primary font-12 fw-semibold">TRANSAKSI & RELAWAN</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.donations.index') ? 'active' : '' }}" href="{{ route('admin.donations.index') }}">
                            <i class="ti ti-receipt menu-icon"></i>
                            <span>Riwayat Donasi</span>
                        </a>
                    </li>

                    <li class="menu-label mt-4 text-muted font-11">PORTAL DEPAN</li>
                    <li class="nav-item">
                        <a class="nav-link text-info" href="{{ route('home') }}" target="_blank">
                            <i class="ti ti-external-link menu-icon"></i>
                            <span>Lihat Website Publik</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- end left-sidebar -->
