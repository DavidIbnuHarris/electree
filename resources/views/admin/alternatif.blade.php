@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold" style="color: #445566;">Kelola Data Alternatif</h3>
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
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0 fw-bold" style="color: #6c9bcf;"><i class="bi bi-box me-2"></i> Form & Tabel Alternatif</h5>
    </div>
    <div class="card-body p-4">
        <!-- Form Tambah -->
        <form action="/admin/alternatif" method="POST" class="row g-3 mb-4">
            @csrf
            <div class="col-md-10">
                <input type="text" name="nama_alternatif" class="form-control bg-light border-0" placeholder="Nama Alternatif (Contoh: Universitas Pahlawan)" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn w-100 fw-medium shadow-sm" style="background-color: #6c9bcf; color: white;">Simpan Baru</button>
            </div>
        </form>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead style="background-color: #f4f9fd; color: #445566;">
                    <tr>
                        <th width="10%">No</th>
                        <th class="text-start">Nama Alternatif</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alternatif as $index => $a)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start fw-medium">{{ $a->nama_alternatif }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#editAlternatif{{ $a->id }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>

                                <form action="/admin/alternatif/{{ $a->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus alternatif ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editAlternatif{{ $a->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header border-bottom-0" style="background-color: #6c9bcf; color: white;">
                                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Alternatif</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="/admin/alternatif/{{ $a->id }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4 text-start">
                                        <div class="mb-3">
                                            <label class="form-label fw-medium text-secondary">Nama Alternatif</label>
                                            <input type="text" name="nama_alternatif" class="form-control bg-light border-0" value="{{ $a->nama_alternatif }}" required>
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
                        <td colspan="3" class="text-center text-muted py-4">Belum ada data alternatif.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection