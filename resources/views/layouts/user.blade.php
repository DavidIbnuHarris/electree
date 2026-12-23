<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK ELECTRE')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { 
            background-color: #f4f9fd; 
            color: #445566;
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e3f2fd;
            box-shadow: 0 2px 10px rgba(151, 215, 255, 0.2);
        }
        .navbar-brand {
            font-weight: 800;
            color: #6c9bcf !important;
            letter-spacing: 0.5px;
        }
        .card-alternatif { 
            border-top: 4px solid #6c9bcf; 
        }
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
    <!-- Navbar untuk Logout -->
    <nav class="navbar navbar-expand mb-4 py-3">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fs-4">
                <i class="bi bi-cpu me-2"></i> SPK ELECTRE
            </span>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-secondary small fw-medium d-none d-sm-inline">Sistem Pendukung Keputusan</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0 border-start ps-3 border-light">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill shadow-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Kuesioner -->
    <div class="container pb-5">
        @yield('content')
    </div>

</body>
</html>