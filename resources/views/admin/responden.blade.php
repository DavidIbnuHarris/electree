@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #445566;">Data Hasil Responden</h4>
        <p class="text-muted small mb-0">Daftar mahasiswa yang telah mengisi kuesioner beserta detail perhitungan ELECTRE pribadi</p>
    </div>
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

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-3 mb-5">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
                <i class="bi bi-people-fill me-2"></i> Daftar Responden
            </h5>
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa;">
                Total: {{ count($responden) }} Orang
            </span>
        </div>

        <!-- Pencarian Cepat Nama / NIM -->
        <div style="min-width: 260px;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-0 text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="searchResponden" class="form-control bg-light border-0" placeholder="Cari nama atau NIM...">
            </div>
        </div>
    </div>

    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0" id="tabelResponden">
                <thead style="background-color: #f4f9fd; color: #445566;">
                    <tr>
                        <th width="6%">No</th>
                        <th class="text-start">Nama Lengkap</th>
                        <th width="16%">NIM</th>
                        <th width="14%">Semester</th>
                        <th width="18%">Waktu Mengisi</th>
                        <th width="25%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @forelse($responden as $resp)
                    <tr class="baris-responden">
                        <td class="fw-bold text-secondary">{{ $no++ }}</td>
                        <td class="text-start fw-semibold nama-mhs" style="color: #445566;">
                            {{ $resp->nama }}
                        </td>
                        <td class="nim-mhs">
                            <span class="badge bg-light text-dark border px-3 py-2 fw-medium">
                                {{ $resp->nim }}
                            </span>
                        </td>
                        <td>
                            @if($resp->semester !== '-')
                                <span class="badge rounded-pill px-3 py-2 text-nowrap" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa;">
                                    Semester {{ $resp->semester }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-muted small text-nowrap">
                            {{ $resp->waktu ? \Carbon\Carbon::parse($resp->waktu)->format('d M Y, H:i') : '-' }}
                        </td>
                        <td>
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <!-- Tombol Lihat Nilai & Perhitungan Pribadi -->
                                <a href="{{ url('/admin/responden/detail?nim=' . urlencode($resp->nim) . '&user_id=' . $resp->user_id) }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill text-nowrap">
                                    <i class="bi bi-eye me-1"></i> Lihat Nilai
                                </a>

                                <!-- Tombol Hapus Responden -->
                                <form action="{{ url('/admin/responden') }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin menghapus seluruh data kuesioner milik {{ $resp->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="nim" value="{{ $resp->nim }}">
                                    <input type="hidden" name="user_id" value="{{ $resp->user_id }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill text-nowrap">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-people fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada data responden yang masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchResponden').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelResponden tbody tr.baris-responden');

        rows.forEach(row => {
            const nama = row.querySelector('.nama-mhs').textContent.toLowerCase();
            const nim = row.querySelector('.nim-mhs').textContent.toLowerCase();
            row.style.display = (nama.includes(keyword) || nim.includes(keyword)) ? '' : 'none';
        });
    });
</script>
@endsection