@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #445566;">Kelola Master Data Kuesioner</h4>
    <a href="{{ url('/admin') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 bg-white">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- ============================================== -->
<!-- 1. BAGIAN LANGKAH-LANGKAH PENGISIAN KUESIONER  -->
<!-- ============================================== -->
<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
            <i class="bi bi-signpost-split me-2"></i> Langkah-Langkah Pengisian Kuesioner
        </h5>
        <span class="badge rounded-pill px-3 py-1" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa;">
            Tampil di Atas Form User
        </span>
    </div>

    <div class="card-body p-4">
        <!-- Form Tambah Langkah Panduan -->
        <form action="{{ url('/admin/panduan') }}" method="POST" class="row g-3 mb-4">
            @csrf
            <div class="col-md-2">
                <input type="number" name="urutan" class="form-control bg-light border-0" placeholder="Urutan (1)" value="{{ count($panduan ?? []) + 1 }}" required>
            </div>
            <div class="col-md-8">
                <input type="text" name="teks_panduan" class="form-control bg-light border-0" placeholder="Tulis instruksi langkah pengisian kuesioner..." required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn w-100 fw-medium shadow-sm" style="background-color: #6c9bcf; color: white;">
                    Simpan
                </button>
            </div>
        </form>

        <!-- Tabel Langkah Panduan -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead style="background-color: #f4f9fd; color: #445566;">
                    <tr>
                        <th width="14%">Urutan</th>
                        <th class="text-start">Instruksi / Langkah Pengisian</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($panduan ?? [] as $p)
                    <tr>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa;">
                                Langkah {{ $p->urutan }}
                            </span>
                        </td>
                        <td class="text-start fw-medium" style="color: #445566;">{{ $p->teks_panduan }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#editPanduan{{ $p->id }}">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>

                                <form action="{{ url('/admin/panduan/'.$p->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin menghapus langkah panduan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada langkah panduan khusus. Tambahkan instruksi di atas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- 2. BAGIAN DATA PERNYATAAN KUESIONER            -->
<!-- ============================================== -->
<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
            <i class="bi bi-card-checklist me-2"></i> Data Pernyataan Kuesioner
        </h5>
    </div>

    <div class="card-body p-4">
        <!-- Form Tambah Pernyataan + Pilih Alternatif & Kriteria -->
        <form action="{{ url('/admin/pertanyaan') }}" method="POST" class="row g-3 mb-4">
            @csrf
            <div class="col-md-3">
                <select name="alternatif_id" class="form-select bg-light border-0" required>
                    <option value="">-- Pilih Alternatif --</option>
                    @foreach($alternatif as $alt)
                        <option value="{{ $alt->id }}">{{ $alt->nama_alternatif }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="kriteria_id" class="form-select bg-light border-0" required>
                    <option value="">-- Pilih Kriteria --</option>
                    @foreach($kriteria as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kriteria }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="teks_pertanyaan" class="form-control bg-light border-0" placeholder="Masukkan teks pernyataan..." required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn w-100 fw-medium shadow-sm" style="background-color: #6c9bcf; color: white;">
                    Simpan
                </button>
            </div>
        </form>

        <!-- Tabel Pernyataan -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead style="background-color: #f4f9fd; color: #445566;">
                    <tr>
                        <th width="6%">No</th>
                        <th width="20%" class="text-start">Alternatif</th>
                        <th width="18%" class="text-start">Kriteria</th>
                        <th class="text-start">Teks Pernyataan</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pertanyaan as $index => $item)
                    <tr>
                        <td class="fw-bold text-secondary">{{ $index + 1 }}</td>
                        <td class="text-start fw-medium text-secondary">
                            {{ $item->alternatif->nama_alternatif ?? 'Semua Alternatif' }}
                        </td>
                        <td class="text-start">
                            <span class="badge px-3 py-2" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa;">
                                {{ $item->kriteria->nama_kriteria ?? 'Belum dipilih' }}
                            </span>
                        </td>
                        <td class="text-start fw-medium">{{ $item->teks_pertanyaan }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#editPertanyaan{{ $item->id }}">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>

                                <form action="{{ url('/admin/pertanyaan/'.$item->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin menghapus pernyataan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data pernyataan kuesioner.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- 3. BAGIAN KELOLA SKALA KUESIONER               -->
<!-- ============================================== -->
<div class="card shadow-sm border-0 rounded-3 mb-5">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
            <i class="bi bi-bar-chart-steps me-2"></i> Kelola Skala Kuesioner
        </h5>
    </div>

    <div class="card-body p-4">
        <form action="{{ url('/admin/skala') }}" method="POST" class="row g-3 mb-4">
            @csrf
            <div class="col-md-3">
                <input type="number" name="nilai" class="form-control bg-light border-0" placeholder="Nilai (Contoh: 1)" required>
            </div>
            <div class="col-md-7">
                <input type="text" name="keterangan" class="form-control bg-light border-0" placeholder="Keterangan (Contoh: Sangat Buruk)" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn w-100 fw-medium shadow-sm" style="background-color: #6c9bcf; color: white;">
                    Simpan
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead style="background-color: #f4f9fd; color: #445566;">
                    <tr>
                        <th width="15%">Nilai Skala</th>
                        <th class="text-start">Keterangan Penilaian</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skala as $s)
                    <tr>
                        <td class="fw-bold fs-5 text-secondary">{{ $s->nilai }}</td>
                        <td class="text-start fw-medium">{{ $s->keterangan }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#editSkala{{ $s->id }}">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>

                                <form action="{{ url('/admin/skala/'.$s->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin menghapus skala ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada data skala kuesioner.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- SEMUA MODAL EDIT (DITEMPATKAN DI LUAR TABEL)    -->
<!-- ============================================== -->

<!-- Modal Edit Panduan -->
@foreach($panduan ?? [] as $p)
<div class="modal fade" id="editPanduan{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0" style="background-color: #6c9bcf; color: white;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Langkah Panduan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/panduan/'.$p->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Nomor Urut</label>
                        <input type="number" name="urutan" class="form-control bg-light border-0" value="{{ $p->urutan }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Teks Langkah Pengisian</label>
                        <textarea name="teks_panduan" rows="3" class="form-control bg-light border-0" required>{{ $p->teks_panduan }}</textarea>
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
@endforeach

<!-- Modal Edit Pernyataan -->
@foreach($pertanyaan as $item)
<div class="modal fade" id="editPertanyaan{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0" style="background-color: #6c9bcf; color: white;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Pernyataan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/pertanyaan/'.$item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Alternatif (Mata Kuliah)</label>
                        <select name="alternatif_id" class="form-select bg-light border-0" required>
                            <option value="">-- Pilih Alternatif --</option>
                            @foreach($alternatif as $alt)
                                <option value="{{ $alt->id }}" {{ $item->alternatif_id == $alt->id ? 'selected' : '' }}>
                                    {{ $alt->nama_alternatif }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Kriteria Penilaian</label>
                        <select name="kriteria_id" class="form-select bg-light border-0" required>
                            <option value="">-- Pilih Kriteria --</option>
                            @foreach($kriteria as $k)
                                <option value="{{ $k->id }}" {{ $item->kriteria_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kriteria }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Teks Pernyataan</label>
                        <textarea name="teks_pertanyaan" rows="3" class="form-control bg-light border-0" required>{{ $item->teks_pertanyaan }}</textarea>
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
@endforeach

<!-- Modal Edit Skala -->
@foreach($skala as $s)
<div class="modal fade" id="editSkala{{ $s->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0" style="background-color: #6c9bcf; color: white;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Skala</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/skala/'.$s->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Nilai Skala</label>
                        <input type="number" name="nilai" class="form-control bg-light border-0" value="{{ $s->nilai }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-secondary">Keterangan Penilaian</label>
                        <input type="text" name="keterangan" class="form-control bg-light border-0" value="{{ $s->keterangan }}" required>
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
@endforeach
@endsection