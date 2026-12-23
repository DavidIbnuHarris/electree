@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #445566;">Kelola Master Data</h4>
    <a href="{{ url('/admin') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-3">
    <!-- Header Card Biru Soft + Ikon -->
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
            <i class="bi bi-list-check me-2"></i> Data Kriteria
        </h5>
    </div>

    <div class="card-body p-4">
        <!-- Form Tambah Kriteria (Input bg-light border-0 & Tombol Biru Soft) -->
        <form action="/admin/kriteria" method="POST" class="row g-3 mb-4">
            @csrf
            <div class="col-md-4">
                <input type="text" name="nama_kriteria" class="form-control bg-light border-0" placeholder="Nama Kriteria (Contoh: Harga)" required>
            </div>
            <div class="col-md-3">
                <select name="jenis" class="form-select bg-light border-0" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="benefit">Benefit (Keuntungan)</option>
                    <option value="cost">Cost (Biaya)</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" step="0.01" name="bobot" class="form-control bg-light border-0" placeholder="Bobot (Contoh: 0.3)" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn w-100 fw-medium shadow-sm" style="background-color: #6c9bcf; color: white;">
                    Simpan
                </button>
            </div>
        </form>

        <!-- Tabel Bersih Tanpa Border Vertikal -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead style="background-color: #f4f9fd; color: #445566;">
                    <tr>
                        <th width="8%">No</th>
                        <th class="text-start">Nama Kriteria</th>
                        <th width="15%">Jenis</th>
                        <th width="15%">Bobot</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriteria as $index => $k)
                    <tr>
                        <td class="fw-bold text-secondary">{{ $index + 1 }}</td>
                        <td class="text-start fw-medium">{{ $k->nama_kriteria }}</td>
                        <td>
                            <span class="badge bg-light text-dark border px-3 py-1">{{ $k->jenis }}</span>
                        </td>
                        <td class="fw-medium">{{ $k->bobot }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <!-- Tombol Edit Kapsul + Ikon -->
                                <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#editKriteria{{ $k->id }}">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>

                                <!-- Tombol Hapus Kapsul + Ikon -->
                                <form action="/admin/kriteria/{{ $k->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Edit Kriteria -->
                    <div class="modal fade" id="editKriteria{{ $k->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header border-bottom-0" style="background-color: #6c9bcf; color: white;">
                                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Kriteria</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="/admin/kriteria/{{ $k->id }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4 text-start">
                                        <div class="mb-3">
                                            <label class="form-label fw-medium text-secondary">Nama Kriteria</label>
                                            <input type="text" name="nama_kriteria" class="form-control bg-light border-0" value="{{ $k->nama_kriteria }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-medium text-secondary">Jenis Kriteria</label>
                                            <select name="jenis" class="form-select bg-light border-0" required>
                                                <option value="benefit" {{ $k->jenis == 'benefit' ? 'selected' : '' }}>Benefit</option>
                                                <option value="cost" {{ $k->jenis == 'cost' ? 'selected' : '' }}>Cost</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-medium text-secondary">Bobot</label>
                                            <input type="number" step="0.01" name="bobot" class="form-control bg-light border-0" value="{{ $k->bobot }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0">
                                        <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn px-4 rounded-pill" style="background-color: #6c9bcf; color: white;">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kriteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection