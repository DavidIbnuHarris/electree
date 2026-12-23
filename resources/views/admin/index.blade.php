@extends('layouts.admin')

@section('content')
<h3 class="mb-4 fw-bold" style="color: #445566;">Selamat Datang, Admin!</h3>

<!-- Notifikasi Sukses -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- 3 Kartu Dashboard Ringkasan -->
<div class="row mb-4">
    <!-- Card Alternatif -->
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm rounded-3 h-100" style="background: linear-gradient(135deg, #ffffff 0%, #f4f9fd 100%);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="fw-bold mb-1" style="color: #5abaf5;">TOTAL ALTERNATIF</h6>
                    <h3 class="mb-0 fw-bold" style="color: #445566;">{{ $total_alternatif ?? count($alternatif) }} Data</h3>
                </div>
                <div class="p-3 rounded-circle" style="background-color: rgba(90, 186, 245, 0.1);">
                    <i class="bi bi-box fs-2" style="color: #5abaf5;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Kriteria -->
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm rounded-3 h-100" style="background: linear-gradient(135deg, #ffffff 0%, #f4f9fd 100%);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="fw-bold mb-1" style="color: #5abaf5;">TOTAL KRITERIA</h6>
                    <h3 class="mb-0 fw-bold" style="color: #445566;">{{ $total_kriteria ?? count($kriteria) }} Data</h3>
                </div>
                <div class="p-3 rounded-circle" style="background-color: rgba(90, 186, 245, 0.1);">
                    <i class="bi bi-list-check fs-2" style="color: #5abaf5;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Responden -->
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm rounded-3 h-100" style="background: linear-gradient(135deg, #ffffff 0%, #f4f9fd 100%);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="fw-bold mb-1" style="color: #5abaf5;">TOTAL RESPONDEN</h6>
                    <h3 class="mb-0 fw-bold" style="color: #445566;">{{ $total_responden ?? 0 }} Orang</h3>
                </div>
                <div class="p-3 rounded-circle" style="background-color: rgba(90, 186, 245, 0.1);">
                    <i class="bi bi-people fs-2" style="color: #5abaf5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Navigasi Cepat Menu Sistem -->
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
            <i class="bi bi-grid-1x2 me-2"></i> Navigasi Cepat Sistem SPK ELECTRE
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ url('/admin/alternatif') }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 border h-100 d-flex align-items-center gap-3" style="background-color: #f8fbff; border-color: #e3f2fd !important;">
                        <div class="rounded-3 p-2 text-white" style="background-color: #6c9bcf;">
                            <i class="bi bi-box fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="color: #445566;">Data Alternatif</div>
                            <small class="text-muted">Kelola daftar mata kuliah</small>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ url('/admin/kriteria') }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 border h-100 d-flex align-items-center gap-3" style="background-color: #f8fbff; border-color: #e3f2fd !important;">
                        <div class="rounded-3 p-2 text-white" style="background-color: #6c9bcf;">
                            <i class="bi bi-list-check fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="color: #445566;">Data Kriteria</div>
                            <small class="text-muted">Atur kriteria & bobot preferensi</small>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ url('/admin/data-kuesioner') }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 border h-100 d-flex align-items-center gap-3" style="background-color: #f8fbff; border-color: #e3f2fd !important;">
                        <div class="rounded-3 p-2 text-white" style="background-color: #6c9bcf;">
                            <i class="bi bi-card-checklist fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="color: #445566;">Data Kuesioner</div>
                            <small class="text-muted">Kelola pernyataan & skala Likert</small>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="{{ url('/admin/responden') }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 border h-100 d-flex align-items-center gap-3" style="background-color: #f8fbff; border-color: #e3f2fd !important;">
                        <div class="rounded-3 p-2 text-white" style="background-color: #5abaf5;">
                            <i class="bi bi-people fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="color: #445566;">Data Hasil Responden</div>
                            <small class="text-muted">Lihat biodata mahasiswa, rincian nilai & hapus data</small>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="{{ url('/admin/perhitungan') }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 border h-100 d-flex align-items-center gap-3" style="background-color: #f8fbff; border-color: #e3f2fd !important;">
                        <div class="rounded-3 p-2 text-white" style="background-color: #5abaf5;">
                            <i class="bi bi-calculator fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="color: #445566;">Perhitungan Data ELECTRE</div>
                            <small class="text-muted">Lihat 7 tahapan matriks & hasil perangkingan</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection