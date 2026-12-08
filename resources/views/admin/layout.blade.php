{{-- resources/views/admin/layout.blade.php --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Trang Admin')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
        }
        nav.sidebar {
            width: 220px;
            background-color: #223338ff;
            color: white;
            min-height: 100vh;
            position: fixed;
        }
        nav.sidebar a {
            color: white;
            text-decoration: none;
        }
        nav.sidebar .nav-link.active,
        nav.sidebar .nav-link:hover {
            background-color: #374151;
            color: #3b82f6;
        }
        main.content {
            margin-left: 220px;
            padding: 20px;
            flex-grow: 1;
            background-color: #f8fafc;
        }
        .sidebar-header {
            padding: 1.5rem 1rem;
            font-size: 1.3rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid #374151;
        }
        .sidebar-header .icon-circle {
            display: inline-block;
            width: 60px;
            height: 60px;
            background-color: #2563eb;
            border-radius: 50%;
            line-height: 60px;
            color: white;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>

    {{-- SIDEBAR --}}
    <nav class="sidebar d-flex flex-column">
        <div class="sidebar-header text-center">

            @auth('nhanvien')
                @php
                    $user = Auth::guard('nhanvien')->user();
                    $avatar = $user->NV_AVATAR ? asset($user->NV_AVATAR) : null;
                @endphp

                {{-- Avatar --}}
                <a href="{{ route('admin.staffs.profile') }}" class="text-decoration-none">
                    @if($avatar)
                        <img src="{{ $avatar }}" alt="Avatar" class="rounded-circle"
                             style="width:60px; height:60px; object-fit:cover; cursor:pointer;">
                    @else
                        <div class="icon-circle mx-auto mb-1" style="background:#6c757d;">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    @endif
                </a>

                {{-- Tên + Email --}}
                <div class="fw-bold text-white">{{ $user->NV_TEN }}</div>
                <div class="text-white-50" style="font-size: 0.9rem;">{{ $user->NV_EMAIL }}</div>
            @endauth
        </div>

        <ul class="nav flex-column mt-3">

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif">
                    <i class="bi bi-house-door-fill me-2"></i> Trang chủ
                </a>
            </li>

        

            <li class="nav-item">
                <a href="{{ route('admin.staffs.index') }}" class="nav-link @if(request()->routeIs('admin.staffs.*') && !request()->routeIs('admin.staffs.profile')) active @endif">
                    <i class="bi bi-person-badge-fill me-2"></i> Quản lý nhân viên
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.customers.index') }}" class="nav-link @if(request()->routeIs('admin.customers.*')) active @endif">
                    <i class="bi bi-people-fill me-2"></i> Quản lý khách hàng
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.products.index') }}" class="nav-link @if(request()->routeIs('admin.products.*')) active @endif">
                    <i class="bi bi-box-seam me-2"></i> Quản lý sản phẩm
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.invoices.index') }}" class="nav-link @if(request()->routeIs('admin.invoices.*')) active @endif">
                    <i class="bi bi-receipt-cutoff me-2"></i> Quản lý hóa đơn
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.inventory.index') }}" class="nav-link @if(request()->routeIs('admin.inventory.*')) active @endif">
                    <i class="bi bi-box-seam me-2"></i> Quản lý kho
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.promotions.index') }}" class="nav-link @if(request()->routeIs('admin.promotions.*')) active @endif">
                    <i class="bi bi-gift-fill me-2"></i> Quản lý khuyến mãi
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.partners.index') }}"
                    class="nav-link 
                    @if(
                            request()->routeIs('admin.partners.*') ||
                            request()->routeIs('admin.producer.*') ||
                            request()->routeIs('admin.shipping.*') ||
                            request()->routeIs('admin.shipping_order.*')
                        ) active @endif">
                    <i class="bi bi-people-fill me-2"></i> Quản lý đối tác
                </a>
            </li>

             <li class="nav-item">
                <a href="{{ route('admin.reports') }}" class="nav-link @if(request()->routeIs('admin.reports')) active @endif">
                    <i class="bi bi-bar-chart-line-fill me-2"></i> Quản lý báo cáo
                </a>
            </li>

            {{-- ĐĂNG XUẤT --}}
            <li class="nav-item mt-auto">
                <a href="#" onclick="confirmLogout(event)" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                </a>
            </li>

        </ul>
    </nav>

    {{-- Form Logout --}}
    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    {{-- NỘI DUNG --}}
    <main class="content">
        @if(session('success'))
            <script>alert("{{ session('success') }}");</script>
        @endif
        @if(session('error'))
            <script>alert("{{ session('error') }}");</script>
        @endif

        @yield('content')
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- SCRIPT CONFIRM LOGOUT --}}
    <script>
        function confirmLogout(e) {
            e.preventDefault();
            if (confirm("Bạn có chắc chắn muốn đăng xuất không?")) {
                document.getElementById('logout-form').submit();
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
