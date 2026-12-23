<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Keputusan - SPK ELECTRE</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f9fd;
            background-image: url("data:image/svg+xml,%3Csvg width='120' height='120' viewBox='0 0 120 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%236c9bcf' fill-opacity='0.15' font-family='monospace' font-weight='bold' font-size='16'%3E%3Ctext x='15' y='28'%3E%2B%3C/text%3E%3Ctext x='75' y='25'%3E%E2%88%91%3C/text%3E%3Ctext x='45' y='58'%3E%C3%97%3C/text%3E%3Ctext x='100' y='62'%3E%C3%B7%3C/text%3E%3Ctext x='18' y='92'%3E%E2%88%9A%3C/text%3E%3Ctext x='72' y='96'%3E%3D%3C/text%3E%3Ccircle cx='48' cy='20' r='2'/%3E%3Ccircle cx='105' cy='95' r='2'/%3E%3Ccircle cx='15' cy='60' r='2'/%3E%3C/g%3E%3C/svg%3E");
            color: #445566;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow-x: hidden;
        }

        body::before, body::after {
            content: '';
            position: fixed;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(151, 215, 255, 0.25) 0%, rgba(244, 249, 253, 0) 70%);
            z-index: -1;
            pointer-events: none;
        }
        body::before { top: -100px; left: -100px; }
        body::after { bottom: -100px; right: -100px; }

        .result-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border: 1px solid #e3f2fd;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(108, 155, 207, 0.15);
            overflow: hidden;
        }

        .success-badge-icon {
            width: 68px;
            height: 68px;
            background: linear-gradient(135deg, #6c9bcf 0%, #97D7FF 100%);
            color: #ffffff;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            box-shadow: 0 8px 20px rgba(108, 155, 207, 0.3);
            margin-bottom: 16px;
        }

        .card-header-soft {
            background: linear-gradient(135deg, #6c9bcf 0%, #5b8bc2 100%);
            color: #ffffff;
            padding: 18px 28px;
            border: none;
        }

        .biodata-banner {
            background-color: #f8fbff;
            border: 1px solid #d0e6fa;
            border-radius: 16px;
            padding: 16px 20px;
        }

        .table-custom thead th {
            background-color: #f4f9fd;
            color: #445566;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 2px solid #e3f2fd;
            padding: 16px;
        }

        .table-custom tbody td {
            padding: 16px;
            border-bottom: 1px solid #f0f6fc;
            color: #445566;
        }

        .row-winner {
            background-color: #f0f8ff !important;
        }

        .rank-badge {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .rank-1 {
            background: linear-gradient(135deg, #6c9bcf 0%, #97D7FF 100%);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(108, 155, 207, 0.35);
        }

        .rank-other {
            background-color: #f4f9fd;
            color: #6c9bcf;
            border: 1px solid #d0e6fa;
        }

        .conclusion-box {
            background-color: #f4f9fd;
            border: 1px solid #d0e6fa;
            border-left: 5px solid #6c9bcf;
            border-radius: 14px;
            padding: 18px 22px;
            color: #445566;
        }

        .btn-soft-primary {
            background: linear-gradient(135deg, #6c9bcf 0%, #5889c2 100%);
            border: none;
            border-radius: 50px;
            color: #ffffff;
            font-weight: 600;
            padding: 12px 28px;
            box-shadow: 0 6px 18px rgba(108, 155, 207, 0.32);
            transition: all 0.25s ease;
        }

        .btn-soft-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(108, 155, 207, 0.42);
            color: #ffffff;
        }

        .btn-soft-outline {
            background-color: #ffffff;
            border: 1.5px solid #6c9bcf;
            border-radius: 50px;
            color: #6c9bcf;
            font-weight: 600;
            padding: 11px 28px;
            box-shadow: 0 4px 12px rgba(108, 155, 207, 0.14);
            transition: all 0.25s ease;
        }

        .btn-soft-outline:hover {
            background-color: #eef6fc;
            border-color: #5889c2;
            color: #4e7fb8;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center">
            @if(Auth::check() && Auth::user()->role === 'admin')
                <a href="{{ url('/admin') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill bg-white shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Admin
                </a>
            @else
                <div></div>
            @endif
            
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill bg-white shadow-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    @php
        $daftar_hasil = $tahap_7_hasil_akhir ?? $hasil_akhir ?? [];
    @endphp

    <div class="container d-flex justify-content-center mb-5">
        <div class="col-md-9 col-lg-8">

            <div class="text-center mb-4">
                <div class="success-badge-icon">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <h2 class="fw-bold mb-1" style="color: #445566;">Terima Kasih!</h2>
                <p class="text-muted mb-0">Jawaban kuesioner pribadi Anda telah berhasil diproses menggunakan metode <strong style="color: #6c9bcf;">ELECTRE</strong>.</p>
            </div>

            <div class="result-card">
                <div class="card-header-soft d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2 fw-bold">
                        <i class="bi bi-trophy-fill fs-5"></i>
                        <span>Hasil Rekomendasi Pribadi</span>
                    </div>
                    <span class="badge bg-white text-secondary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                        SPK ELECTRE
                    </span>
                </div>

                <div class="card-body p-4 p-md-5">

                    <!-- Identitas Responden -->
                    @if(isset($responden))
                    <div class="biodata-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 44px; height: 44px; background-color: #6c9bcf;">
                                <i class="bi bi-person-fill fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-bold" style="color: #445566;">{{ $responden->nama }}</div>
                                <div class="small text-muted">NIM: <strong>{{ $responden->nim }}</strong></div>
                            </div>
                        </div>
                        @if($responden->semester !== '-')
                            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #eef6fc; color: #6c9bcf; border: 1px solid #cde4f9;">
                                Semester {{ $responden->semester }}
                            </span>
                        @endif
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover table-custom text-center align-middle mb-0">
                            <thead>
                                <tr>
                                    <th width="18%">Peringkat</th>
                                    <th class="text-start">Nama Alternatif</th>
                                    <th width="28%">Skor Dominasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($daftar_hasil) > 0)
                                    @foreach($daftar_hasil as $index => $hasil)
                                        <tr class="{{ $index === 0 ? 'row-winner fw-bold' : '' }}">
                                            <td>
                                                @if($index === 0)
                                                    <span class="rank-badge rank-1" title="Peringkat Terbaik">
                                                        <i class="bi bi-award-fill"></i>
                                                    </span>
                                                @else
                                                    <span class="rank-badge rank-other">
                                                        {{ $index + 1 }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-start">
                                                {{ $hasil['nama'] }}
                                                @if($index === 0)
                                                    <span class="badge rounded-pill ms-2 px-2 py-1" style="background-color: #6c9bcf; color: white; font-size: 0.72rem;">
                                                        Rekomendasi Utama
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-semibold">
                                                    {{ $hasil['skor_dominasi'] ?? $hasil['nilai_v'] ?? 0 }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="3" class="text-muted py-5">
                                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                            Belum ada data perhitungan.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if(count($daftar_hasil) > 0)
                        <div class="conclusion-box mt-4 d-flex align-items-start gap-3">
                            <i class="bi bi-info-circle-fill fs-4 mt-1" style="color: #6c9bcf;"></i>
                            <div>
                                <div class="fw-bold mb-1" style="color: #445566;">Kesimpulan Rekomendasi Anda</div>
                                <div class="small text-secondary mb-0">
                                    Berdasarkan penilaian kuesioner pribadi Anda menggunakan metode ELECTRE, sistem merekomendasikan <strong style="color: #6c9bcf;">{{ $daftar_hasil[0]['nama'] }}</strong> sebagai mata kuliah pilihan terbaik untuk Anda dengan skor dominasi tertinggi.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tombol Edit Jawaban & Isi Kuesioner Baru -->
            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                <a href="{{ url('/edit-kuesioner') }}" class="btn btn-soft-outline">
                    <i class="bi bi-pencil-square me-1"></i> Edit Jawaban
                </a>
                <a href="{{ url('/') }}" class="btn btn-soft-primary">
                    <i class="bi bi-arrow-repeat me-1"></i> Isi Kuesioner Baru
                </a>
            </div>

        </div>
    </div>

    <footer class="text-center py-3 text-muted small">
        &copy; {{ date('Y') }} SPK ELECTRE - Sistem Pendukung Keputusan
    </footer>

</body>
</html>