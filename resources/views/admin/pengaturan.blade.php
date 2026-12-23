@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #445566;">Pengaturan Sistem</h4>
        <p class="text-muted small mb-0">Kelola email dan kata sandi untuk akses akun Admin maupun User (Responden)</p>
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

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <!-- ============================================== -->
    <!-- KARTU 1: PENGATURAN AKUN ADMIN -->
    <!-- ============================================== -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
                    <i class="bi bi-shield-lock me-2"></i> Akun Administrator
                </h5>
                <span class="badge rounded-pill px-3 py-1" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa;">
                    Role: Admin
                </span>
            </div>
            <div class="card-body p-4">
                @forelse($admins as $admin)
                    <form action="{{ url('/admin/pengaturan/' . $admin->id) }}" method="POST" class="{{ !$loop->last ? 'pb-4 mb-4 border-bottom' : '' }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary small">Nama Admin</label>
                            <input type="text" name="name" class="form-control bg-light border-0" value="{{ $admin->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary small">Email Login Admin</label>
                            <input type="email" name="email" class="form-control bg-light border-0" value="{{ $admin->email }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-secondary small">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak ingin mengganti)</span></label>
                            <div class="input-group">
                                <input type="password" name="password" id="passAdmin{{ $admin->id }}" class="form-control bg-light border-0" placeholder="Minimal 6 karakter">
                                <button type="button" class="btn bg-light border-0 text-secondary" onclick="togglePass('passAdmin{{ $admin->id }}', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 fw-medium rounded-pill shadow-sm" style="background-color: #6c9bcf; color: white;">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan Admin
                        </button>
                    </form>
                @empty
                    <p class="text-muted text-center py-4 mb-0">Belum ada akun dengan role admin.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- KARTU 2: PENGATURAN AKUN USER (RESPONDEN) -->
    <!-- ============================================== -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-bold" style="color: #5abaf5;">
                    <i class="bi bi-person-check me-2"></i> Akun User (Responden)
                </h5>
                <span class="badge rounded-pill px-3 py-1" style="background-color: #f4f9fd; color: #5abaf5; border: 1px solid #d0e6fa;">
                    Role: User
                </span>
            </div>
            <div class="card-body p-4">
                @forelse($users as $u)
                    <form action="{{ url('/admin/pengaturan/' . $u->id) }}" method="POST" class="{{ !$loop->last ? 'pb-4 mb-4 border-bottom' : '' }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary small">Nama Akun User</label>
                            <input type="text" name="name" class="form-control bg-light border-0" value="{{ $u->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary small">Email Login User</label>
                            <input type="email" name="email" class="form-control bg-light border-0" value="{{ $u->email }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-secondary small">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak ingin mengganti)</span></label>
                            <div class="input-group">
                                <input type="password" name="password" id="passUser{{ $u->id }}" class="form-control bg-light border-0" placeholder="Minimal 6 karakter">
                                <button type="button" class="btn bg-light border-0 text-secondary" onclick="togglePass('passUser{{ $u->id }}', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 fw-medium rounded-pill shadow-sm" style="background-color: #5abaf5; color: white;">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan User
                        </button>
                    </form>
                @empty
                    <!-- Form Tambah Akun User jika di database belum ada role user -->
                    <div class="alert border-0 small mb-3" style="background-color: #f4f9fd; color: #445566;">
                        <i class="bi bi-info-circle me-1" style="color: #6c9bcf;"></i> Belum ada akun dengan role <strong>user</strong>. Buat akun di bawah ini agar responden bisa login langsung ke form kuesioner:
                    </div>
                    <form action="{{ url('/admin/pengaturan/tambah-user') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary small">Nama Akun User</label>
                            <input type="text" name="name" class="form-control bg-light border-0" placeholder="Contoh: Mahasiswa Responden" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium text-secondary small">Email Login User</label>
                            <input type="email" name="email" class="form-control bg-light border-0" placeholder="Contoh: user@spk.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium text-secondary small">Password</label>
                            <input type="password" name="password" class="form-control bg-light border-0" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" class="btn w-100 fw-medium rounded-pill shadow-sm" style="background-color: #5abaf5; color: white;">
                            <i class="bi bi-plus-circle me-1"></i> Buat Akun User
                        </button>
                    </form>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    function togglePass(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endsection