    @php
        $menus = [
            (object) [
            "title" => "Dashboard",
            "path" => "/",
            "icon" => "fas fa-tachometer-alt",
            ],
            (object) [
            "title" => "Produk",
            "path" => "products",
            "icon" => "fas fa-box",
            ],
            (object) [
            "title" => "Kategori",
            "path" => "categories",
            "icon" => "fas fa-tags",
            ],
            (object) [
            "title" => "Laporan",
            "path" => "reports",
            "icon" => "fas fa-chart-bar",
            ],
            (object) [
            "title" => "Logout",
            "path" => "logout",
            "icon" => "fas fa-sign-out-alt",
            ],
    ];
    @endphp
    
    
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="/" class="brand-link">
        <img src="{{ asset('template/dist/img/AdminLTELogo.png') }}" alt="Ahmad-SHD Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Ahmad-SHD</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
            <img src="{{ asset('template/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
            <a href="#" class="d-block">{{ session('user_name') ?? session('username') ?? 'Admin Ahmad-SHD' }}</a>
            <small class="text-muted">Administrator</small>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
            <input class="form-control form-control-sidebar" type="search" placeholder="Cari..." aria-label="Search">
            <div class="input-group-append">
                <button class="btn btn-sidebar">
                <i class="fas fa-search fa-fw"></i>
                </button>
            </div>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
                with font-awesome or any other icon font library -->
                @foreach ($menus as $menu)
                    <li class="nav-item ">
                        @if($menu->path === 'logout')
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-left" style="color: #c2c7d0;">
                                    <i class="nav-icon {{ $menu ->icon }}"></i>
                                    <p>
                                        {{ $menu->title }}
                                    </p>
                                </button>
                            </form>
                        @else
                            <a href="{{ $menu ->path[0] !== '/' ? '/admin/' . $menu ->path : '/admin' }} " class="nav-link {{ request()->path() === 'admin/' . $menu->path ? 'active' : '' }}">
                                <i class="nav-icon {{ $menu ->icon }}"></i>
                                    <p>
                                        {{ $menu->title }}
                                        {{-- <span class="right badge badge-danger">New</span> --}}
                                    </p>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>