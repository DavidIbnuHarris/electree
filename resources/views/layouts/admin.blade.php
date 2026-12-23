<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SPK ELECTRE</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f4f9fd;
            overflow-x: hidden;
            color: #445566;
        }

        /* Tema Sidebar */
        .sidebar {
            height: 100vh;
            background-color: #ffffff;
            color: #445566;
            position: fixed;
            width: 250px;
            box-shadow: 2px 0 15px rgba(151, 215, 255, 0.4);
            border-right: 1px solid #e3f2fd;
        }

        .sidebar-brand {
            padding: 25px 20px;
            font-size: 1.3rem;
            font-weight: 800;
            text-align: center;
            color: #445566;
            border-bottom: 1px solid #e3f2fd;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .sidebar-brand span {
            color: #97D7FF;
        }

        .sidebar a {
            color: #6c7a87;
            text-decoration: none;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: #445566;
            background-color: #f4f9fd;
            border-left: 4px solid #97D7FF;
            font-weight: 600;
        }

        .sidebar a i {
            font-size: 1.1rem;
            color: #97D7FF;
        }

        /* Main Content & Topbar */
        .main-wrapper {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .topbar {
            background-color: #ffffff;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(151, 215, 255, 0.2);
            border-bottom: 1px solid #e3f2fd;
        }

        .topbar h5 {
            color: #6c7a87;
        }

        .content {
            padding: 30px;
        }

        /* Custom Button */
        .btn-outline-danger {
            color: #e74a3b;
            border-color: #ffcdd2;
        }

        .btn-outline-danger:hover {
            background-color: #ffcdd2;
            color: #e74a3b;
            border-color: #ffcdd2;
        }
    </style>
</head>

<body>
    <div class="d-flex">

        <!-- Sidebar Admin -->
        <div class="sidebar">
            <div class="sidebar-brand">
                SPK <span>ELECTRE</span>
            </div>

            <!-- Menu Dashboard -->
            <a href="{{ url('/admin') }}" class="{{ request()->is('admin') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard Master
            </a>

            <!-- Menu Data Alternatif -->
            <a href="{{ url('/admin/alternatif') }}" class="{{ request()->is('admin/alternatif') ? 'active' : '' }}">
                <i class="bi bi-box"></i> Data Alternatif
            </a>

            <!-- Menu Data Kriteria -->
            <a href="{{ url('/admin/kriteria') }}" class="{{ request()->is('admin/kriteria') ? 'active' : '' }}">
                <i class="bi bi-list-check"></i> Data Kriteria
            </a>

            <!-- Menu Data Kuesioner -->
            <a href="{{ url('/admin/data-kuesioner') }}" class="{{ request()->is('admin/data-kuesioner') ? 'active' : '' }}">
                <i class="bi bi-card-checklist"></i> Data Kuesioner
            </a>

            <!-- Menu Data Responden -->
            <a href="{{ url('/admin/responden') }}" class="{{ request()->is('admin/responden*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Responden
            </a>

            <!-- Link ke Kuesioner User -->
            <a href="{{ url('/') }}" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> Form Kuesioner
            </a>

                        <!-- Menu Pengaturan Sistem -->
            <a href="{{ url('/admin/pengaturan') }}" class="{{ request()->is('admin/pengaturan*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Pengaturan Sistem
            </a>
        </div>

        <!-- Main Content Wrapper -->
        <div class="main-wrapper">

            <!-- Top Navbar -->
            <div class="topbar">
                <h5 class="m-0 fw-normal">Dashboard Overview</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-medium" style="color: #6c7a87;">Administrator</span>
                    <i class="bi bi-person-circle fs-3" style="color: #97D7FF;"></i>

                    <form action="{{ route('logout') }}" method="POST" class="m-0 ms-3 border-start ps-3 border-light">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm">Logout</button>
                    </form>
                </div>
            </div>

            <!-- Konten Dinamis -->
            <div class="content">
                @yield('content')
            </div>

        </div>
    </div>

    <!-- Script Bootstrap 5 (Wajib untuk Modal & Dropdown) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>