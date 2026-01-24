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
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        /* ===================== BODY ===================== */
        body { 
            background: #F8F9FA; 
            font-family: 'Inter', sans-serif;
        }

        /* ===================== SIDEBAR ===================== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0D6EFD; /* Primary Blue */
            color: #fff;
            transition: all 0.3s ease;
        }
        .sidebar h5 {
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.9);
            border-radius: 8px;
            transition: all 0.3s ease;
            padding: 0.55rem 0.75rem;
        }
        .sidebar .nav-link i {
            transition: transform 0.3s ease, color 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background: linear-gradient(90deg, rgba(255,255,255,0.15), rgba(255,255,255,0.05));
            color: #fff !important;
        }
        .sidebar .nav-link:hover i {
            transform: scale(1.3);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: #fff;
            color: #0D6EFD !important; /* Gold for active */
            font-weight: 600;
        }
        .sidebar .nav-link.active i {
            color: #0D6EFD;
            transform: scale(1.2);
        }

        /* ===================== NAVBAR ===================== */
        .navbar-custom {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
        }

        /* ===================== KPI CARDS ===================== */
        .kpi-card {
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }
        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .kpi-card i {
            transition: transform 0.3s ease;
        }
        .kpi-card:hover i {
            transform: scale(1.3);
        }

        .card:hover{
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.9s ease-in-out;
        }


        /* ===================== DATATABLES ===================== */
        table.dataTable tbody tr:hover {
            background-color: #e9f2ff; /* soft primary hover */
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.3em 0.6em;
            border-radius: 4px;
        }

        /* ===================== RESPONSIVE ===================== */
        @media(max-width: 992px){
            .sidebar {
                position: fixed;
                left: -300px;
                top: 0;
                z-index: 1030;
                height: 100%;
            }
            .sidebar.show {
                left: 0;
            }
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar p-3">
        <h5 class="mb-4 text-white fw-bold text-uppercase">
            ⚡ Admin Listrik
        </h5>

        <ul class="nav nav-pills flex-column gap-2">

            {{-- Dashboard --}}
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                class="nav-link d-flex align-items-center gap-2
                {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 fs-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- MASTER --}}
            <li class="nav-item mt-3 text-white-50 fw-semibold small text-uppercase">
                Master
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.pelanggan.index') }}"
                class="nav-link d-flex align-items-center gap-2
                {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill fs-5"></i>
                    <span>Pelanggan</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.tarif.index') }}"
                class="nav-link d-flex align-items-center gap-2
                {{ request()->routeIs('admin.tarif.*') ? 'active' : '' }}">
                    <i class="bi bi-lightning-fill fs-5"></i>
                    <span>Tarif</span>
                </a>
            </li>

            {{-- TRANSAKSI --}}
            <li class="nav-item mt-3 text-white-50 fw-semibold small text-uppercase">
                Transaksi
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.penggunaan.index') }}"
                class="nav-link d-flex align-items-center gap-2
                {{ request()->routeIs('admin.penggunaan.*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer fs-5"></i>
                    <span>Penggunaan</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.tagihan.index') }}"
                class="nav-link d-flex align-items-center gap-2
                {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt fs-5"></i>
                    <span>Tagihan</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.pembayaran.index') }}"
                class="nav-link d-flex align-items-center gap-2
                {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack fs-5"></i>
                    <span>Riwayat Pembayaran</span>
                </a>
            </li>

            {{-- LOGOUT --}}
            <li class="nav-item mt-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-light w-100 d-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-box-arrow-right text-primary"></i>
                        <span class="text-primary fw-semibold">Logout</span>
                    </button>
                </form>
            </li>

        </ul>


    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1">
        <!-- TOPBAR -->
        <nav class="navbar navbar-light navbar-custom px-4 shadow-sm">
            <button class="btn btn-outline-secondary d-lg-none me-2" id="toggleSidebar">
                <i class="bi bi-list"></i>
            </button>
            <span class="navbar-text">
                Selamat datang, <strong>{{ auth()->guard('admin')->user()->nama_admin }}</strong>
            </span>
        </nav>

        <!-- MAIN CONTENT -->
        <div class="p-4">
            <!-- PAGE CONTENT -->
            @yield('content')

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.querySelector('.sidebar');
    toggleBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('show');
    });
</script>

@stack('scripts')
</body>
</html>
