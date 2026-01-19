<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Dashboard Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">


<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- DataTables Bootstrap 5 -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


<style>
    body { background:#f8f9fa; }
    .sidebar {
        width: 250px;
        min-height: 100vh;
        background: #212529;
    }
    .sidebar a {
        color: #adb5bd;
        text-decoration: none;
    }
    .sidebar a.active, .sidebar a:hover {
        background: #343a40;
        color: #fff;
    }
</style>


</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar p-3">
        <h5 class="text-white mb-4">⚡ Admin Listrik</h5>


    <ul class="nav nav-pills flex-column gap-1">

        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.pelanggan.index') }}"
            class="nav-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Pelanggan
            </a>
        </li>

        <li class="nav-item">
            <a href="#"
            class="nav-link {{ request()->routeIs('admin.tarif.*') ? 'active' : '' }}">
                <i class="bi bi-lightning"></i> Tarif
            </a>
        </li>

        <li class="nav-item">
            <a href="#"
            class="nav-link {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Tagihan
            </a>
        </li>

        <li class="nav-item mt-3">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-sm btn-danger w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </li>

    </ul>

</div>

<!-- CONTENT -->
<div class="flex-grow-1">
    <nav class="navbar navbar-light bg-white shadow-sm px-4">
        <span class="navbar-text">
            Selamat datang, <strong>{{ auth()->guard('admin')->user()->nama_admin }}</strong>
        </span>
    </nav>

    <div class="p-4">
        @yield('content')
    </div>
</div>


</div>
@stack('scripts')
</body>
</html>
