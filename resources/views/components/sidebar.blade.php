<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header" style="padding: 20px; text-align: center;">
            <a href="{{ url('/admin') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo JGC"
                     style="width: 160px; height: auto; display: block; margin: 0 auto;">
            </a>
        </div>
        <div class="sidebar-menu">
            <style>
                #sidebar .sidebar-wrapper {
                    background: #fff;
                }
                #sidebar .sidebar-title {
                    font-size: 10px !important;
                    text-transform: uppercase;
                    letter-spacing: 1.8px;
                    color: #bbb !important;
                    font-weight: 700;
                    padding: 14px 24px 6px;
                    margin-top: 4px;
                }
                #sidebar .sidebar-item .sidebar-link {
                    color: #555 !important;
                    font-weight: 500;
                    font-size: 14px;
                    border-radius: 10px;
                    margin: 2px 12px;
                    padding: 11px 16px;
                    transition: all 0.2s ease;
                }
                #sidebar .sidebar-item .sidebar-link:hover {
                    background: #f4f9f5 !important;
                    color: #3a7d44 !important;
                }
                #sidebar .sidebar-item.active > .sidebar-link {
                    background: #3a7d44 !important;
                    color: #fff !important;
                    font-weight: 600;
                    box-shadow: 0 4px 12px rgba(58,125,68,0.25);
                }
                #sidebar .sidebar-item.active > .sidebar-link i {
                    color: #fff !important;
                }
                #sidebar .sidebar-item .sidebar-link i {
                    color: #3a7d44;
                    font-size: 18px;
                    margin-right: 10px;
                    width: 20px;
                    text-align: center;
                }
                #sidebar .submenu {
                    padding-left: 0;
                }
                #sidebar .submenu .submenu-item a {
                    color: #777 !important;
                    font-size: 13px;
                    padding: 8px 16px 8px 54px;
                    border-radius: 8px;
                    margin: 1px 12px;
                    display: block;
                    transition: all 0.2s ease;
                }
                #sidebar .submenu .submenu-item a:hover,
                #sidebar .submenu .submenu-item.active a {
                    color: #3a7d44 !important;
                    background: #f4f9f5;
                    font-weight: 500;
                }
                #sidebar .sidebar-divider {
                    border-top: 1px solid #f0f0f0;
                    margin: 8px 24px;
                }
                #sidebar .logout-link {
                    color: #cc3333 !important;
                }
                #sidebar .logout-link i {
                    color: #cc3333 !important;
                }
                #sidebar .logout-link:hover {
                    background: #fdf0f0 !important;
                }
            </style>

            <ul class="menu">
                @if(Auth::user()->role !== 'sales')
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item {{ Request::is('admin') ? 'active' : '' }}">
                    <a href="{{ url('/admin') }}" class="sidebar-link">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if(Auth::user()->role !== 'approval')
                <li class="sidebar-item {{ Request::is('company-profile/slider*') ? 'active' : '' }}">
                    <a href="{{ url('company-profile/slider') }}" class="sidebar-link">
                        <i class="bi bi-images"></i>
                        <span>Banner</span>
                    </a>
                </li>

                <li class="sidebar-item {{ Request::is('cms/manage-product*') ? 'active' : '' }}">
                    <a href="{{ url('cms/manage-product') }}" class="sidebar-link">
                        <i class="bi bi-house-door"></i>
                        <span>Cluster</span>
                    </a>
                </li>

                <li class="sidebar-item {{ Request::is('cms/fasilitas*') ? 'active' : '' }}">
                    <a href="{{ url('cms/fasilitas') }}" class="sidebar-link">
                        <i class="bi bi-tools"></i>
                        <span>Fasilitas</span>
                    </a>
                </li>
                @endif

                <li class="sidebar-title">Pengaturan</li>

                @if(Auth::user()->role === 'approval' || Auth::user()->role === 'super_admin')
                <li class="sidebar-item {{ Request::is('cms/approvals*') ? 'active' : '' }}">
                    <a href="{{ url('cms/approvals') }}" class="sidebar-link">
                        <i class="bi bi-check2-square"></i>
                        <span>Approval</span>
                        @php $pendingCount = \App\Models\ApprovalRequest::where('status','pending')->count(); @endphp
                        @if($pendingCount > 0)
                            <span style="background:#e65100;color:#fff;font-size:10px;padding:2px 6px;border-radius:10px;margin-left:auto;">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </li>
                @endif

                @if(Auth::user()->role !== 'approval')
                <li class="sidebar-item {{ Request::is('cms/sales*') ? 'active' : '' }}">
                    <a href="{{ url('cms/sales') }}" class="sidebar-link">
                        <i class="bi bi-person-badge"></i>
                        <span>Sales</span>
                    </a>
                </li>
                @endif

                <li class="sidebar-item {{ Request::is('cms/leads*') ? 'active' : '' }}">
                    <a href="{{ url('cms/leads') }}" class="sidebar-link">
                        <i class="bi bi-link-45deg"></i>
                        <span>Leads</span>
                    </a>
                </li>

                @if(Auth::user()->role === 'super_admin')
                <li class="sidebar-item {{ Request::is('cms/settings*') ? 'active' : '' }}">
                    <a href="{{ url('cms/settings') }}" class="sidebar-link">
                        <i class="bi bi-gear"></i>
                        <span>Pengaturan E-Catalog</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->role === 'super_admin')
                <li class="sidebar-item {{ Request::is('admin/user/*') ? 'active' : '' }}">
                    <a href="{{ url('admin/user/manage') }}" class="sidebar-link">
                        <i class="bi bi-people"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                @endif
                @endif

                <div class="sidebar-divider"></div>

                @if(Auth::user()->role !== 'sales')
                <li class="sidebar-item {{ Request::is('change-password') ? 'active' : '' }}">
                    <a href="{{ url('/change-password') }}" class="sidebar-link">
                        <i class="bi bi-key"></i>
                        <span>Ganti Password</span>
                    </a>
                </li>
                @endif

                <li class="sidebar-item">
                    <a href="{{ url('/logout') }}" class="sidebar-link logout-link">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
