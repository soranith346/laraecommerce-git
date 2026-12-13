<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HengHor Admin Dashboard</title>
    
    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Existing CSS -->
    <link rel="stylesheet" href="{{ asset('front-end/admin/main-design.css') }}">

    @stack('styles')
    
</head>
<body>

    <!-- BACKDROP FOR MOBILE -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- SIDEBAR -->
    <nav class="sidebar d-flex flex-column p-3" id="adminSidebar">
        <!-- Logo Area -->
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <span class="text-white fw-bold fs-5 brand-text">HENGHOR<span class="text-primary">.</span></span>
            <button type="button" class="btn btn-sm text-white-50 d-lg-none p-0" id="closeSidebarBtn" aria-label="Close sidebar">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <!-- Workspace Box -->
        <div class="p-2 mb-3 rounded-3 workspace-box">
            <div class="text-white fw-semibold small">Henghor Store</div>
            <small class="d-block" style="font-size: 0.7rem; color: #94a3b8;">Commerce workspace</small>
        </div>

        <!-- Menu Links -->
        <ul class="nav flex-column gap-1 mb-auto">
            <!-- Overview -->
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }} d-flex align-items-center gap-2 py-2 px-3">
                    <i class="bi bi-grid"></i> <span class="menu-text">Overview</span>
                </a>
            </li>

            <!-- Orders -->
            <li class="nav-item">
                <a href="{{ route('admin.view_order') }}" class="nav-link {{ request()->routeIs('admin.view_order') ? 'active' : '' }} d-flex align-items-center gap-2 py-2 px-3">
                    <i class="bi bi-receipt"></i> <span class="menu-text">Orders</span>
                </a>
            </li>

            <!-- Products Dropdown -->
            <li class="nav-item mt-1">
                <a class="nav-link {{ request()->routeIs('admin.*product*') ? 'active' : '' }} d-flex justify-content-between align-items-center py-2 px-3" data-bs-toggle="collapse" href="#productDropdown" role="button" aria-expanded="{{ request()->routeIs('admin.*product*') ? 'true' : 'false' }}" aria-controls="productDropdown">
                    <span class="d-flex align-items-center gap-2"><i class="bi bi-box-seam"></i> <span class="menu-text">Products</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.*product*') ? 'show' : '' }}" id="productDropdown">
                    <ul class="nav flex-column gap-1 pt-1">
                        <li><a href="{{ route('admin.view_product') }}" class="nav-link {{ request()->routeIs('admin.view_product') ? 'active' : '' }}">All products</a></li>
                        <li><a href="{{ route('admin.add_product') }}" class="nav-link {{ request()->routeIs('admin.add_product') ? 'active' : '' }}">Add product</a></li>
                    </ul>
                </div>
            </li>

            <!-- Categories Dropdown -->
            <li class="nav-item mt-1">
                <a class="nav-link {{ request()->routeIs('admin.*category*') ? 'active' : '' }} d-flex justify-content-between align-items-center py-2 px-3" data-bs-toggle="collapse" href="#categoryDropdown" role="button" aria-expanded="{{ request()->routeIs('admin.*category*') ? 'true' : 'false' }}" aria-controls="categoryDropdown">
                    <span class="d-flex align-items-center gap-2"><i class="bi bi-folder"></i> <span class="menu-text">Categories</span></span>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.*category*') ? 'show' : '' }}" id="categoryDropdown">
                    <ul class="nav flex-column gap-1 pt-1">
                        <li><a href="{{ route('admin.viewcategory') }}" class="nav-link {{ request()->routeIs('admin.viewcategory') ? 'active' : '' }}">View category</a></li>
                        <li><a href="{{ route('admin.addcategory') }}" class="nav-link {{ request()->routeIs('admin.addcategory') ? 'active' : '' }}">Add category</a></li>
                    </ul>
                </div>
            </li>
        </ul>

        <!-- Help & Support & Settings Dropdown at Bottom -->
        <div class="pt-3 border-top border-secondary border-opacity-25">
            <ul class="nav flex-column gap-1">
                <!-- Settings Dropdown -->
                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center py-2 px-3 {{ request()->routeIs('profile.*') ? 'active text-white' : '' }}" data-bs-toggle="collapse" href="#settingsDropdown" role="button" aria-expanded="{{ request()->routeIs('profile.*') ? 'true' : 'false' }}">
                        <span class="d-flex align-items-center gap-2"><i class="bi bi-gear"></i> <span class="menu-text">Settings</span></span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    <div class="collapse mt-1 {{ request()->routeIs('profile.*') ? 'show' : '' }}" id="settingsDropdown">
                        <ul class="nav flex-column gap-1">
                            <li>
                                <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active text-white' : '' }} py-1 px-3" style="font-size: 0.85rem;">
                                    <i class="bi bi-key me-1"></i> Change Password
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="nav-link text-danger w-100 text-start border-0 bg-transparent py-1 px-3 d-flex align-items-center gap-1" style="font-size: 0.85rem;">
                                        <i class="bi bi-box-arrow-right me-1"></i> Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="main-wrapper">
        <!-- TOP NAVBAR -->
        <header class="top-navbar px-3 px-md-4 d-flex align-items-center justify-content-between sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-light border d-lg-none d-inline-flex align-items-center justify-content-center" id="openSidebarBtn" style="width: 36px; height: 36px;" aria-label="Open menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-2 transition-all">
                    <div class="go-store-icon rounded-2 p-1.5 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-house-door-fill" style="font-size: 16px;"></i>
                    </div>
                    <div>
                        <span class="d-block text-dark fw-bold" style="font-size: 0.9rem; line-height: 1.2;">Go to Store</span>
                        <span style="font-size: 0.7rem; color: #64748b;" class="d-none d-sm-inline">View Live Website</span>
                    </div>
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <!-- Admin Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle text-dark border d-flex align-items-center gap-2 rounded-pill px-2 px-sm-3 py-1" type="button" data-bs-toggle="dropdown">
                        <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 11px;">
                            {{ strtoupper(substr(Auth::user()->name ?? 'Admin', 0, 2)) }}
                        </span>
                        <span class="small fw-semibold d-none d-sm-inline">{{ Auth::user()->name ?? 'Store Admin' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border">
                        <li><h6 class="dropdown-header text-muted">Store admin</h6></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.edit') }}"><i class="bi bi-key"></i> Change Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                    <i class="bi bi-box-arrow-right"></i> Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- PAGE BODY CONTENT -->
        <main class="p-3 p-md-4 flex-grow-1">
            {{-- Flash Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 text-white" style="background-color: #059669;" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>
                            <strong>Success!</strong> {{ session('success') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Flash Error Message --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 text-white" style="background-color: #dc2626;" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div>
                            <strong>Error!</strong> {{ session('error') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('dashboard')
            @yield('add_category')
            @yield('viewcategory')
            @yield('editcategory')
            @yield('addProduct')
            @yield('viewproduct')
            @yield('vieworder')
            @yield('editproduct')
        </main>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Auto-Dismiss Flash Alerts after 2 seconds with Smooth Opacity Transition --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const alerts = document.querySelectorAll('.alert-dismissible');
            
            alerts.forEach(function (alertElement) {
                setTimeout(function () {
                    const alert = new bootstrap.Alert(alertElement);
                    alert.close();
                }, 2000); // 2000ms = 2 seconds delay before fading out
            });

            // Mobile Sidebar Toggle
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            function openSidebar() {
                sidebar.classList.add('mobile-open');
                backdrop.classList.add('show');
            }

            function closeSidebar() {
                sidebar.classList.remove('mobile-open');
                backdrop.classList.remove('show');
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        });
    </script>

    @stack('scripts')
</body>
</html>