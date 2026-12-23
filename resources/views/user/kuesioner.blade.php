<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($editBiodata) ? 'Edit Jawaban Kuesioner' : 'Kuesioner Pemilihan' }} - SPK ELECTRE</title>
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
            background-image: url("data:image/svg+xml,%3Csvg width='120' height='120' viewBox='0 0 120 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%236c9bcf' fill-opacity='0.14' font-family='monospace' font-weight='bold' font-size='16'%3E%3Ctext x='15' y='28'%3E%2B%3C/text%3E%3Ctext x='75' y='25'%3E%E2%88%91%3C/text%3E%3Ctext x='45' y='58'%3E%C3%97%3C/text%3E%3Ctext x='100' y='62'%3E%C3%B7%3C/text%3E%3Ctext x='18' y='92'%3E%E2%88%9A%3C/text%3E%3Ctext x='72' y='96'%3E%3D%3C/text%3E%3Ccircle cx='48' cy='20' r='2'/%3E%3Ccircle cx='105' cy='95' r='2'/%3E%3Ccircle cx='15' cy='60' r='2'/%3E%3C/g%3E%3C/svg%3E");
            color: #445566;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        #loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(6px);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        /* Kartu Panduan Langkah Pengisian */
        .guide-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #d0e6fa;
            border-left: 5px solid #6c9bcf;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(108, 155, 207, 0.1);
        }

        .step-number-badge {
            width: 26px;
            height: 26px;
            min-width: 26px;
            background-color: #eef6fc;
            color: #6c9bcf;
            border: 1px solid #cde4f9;
            border-radius: 50%;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Progress Bar Sticky di Atas */
        .progress-wrapper {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border: 1px solid #e3f2fd;
            border-radius: 16px;
            padding: 14px 20px;
            box-shadow: 0 6px 20px rgba(108, 155, 207, 0.12);
            position: sticky;
            top: 14px;
            z-index: 100;
        }

        .progress-custom {
            height: 10px;
            background-color: #e8f2fc;
            border-radius: 50px;
            overflow: hidden;
        }

        .progress-bar-custom {
            background: linear-gradient(90deg, #6c9bcf 0%, #5abaf5 100%);
            border-radius: 50px;
            transition: width 0.35s ease;
        }

        /* Kartu Utama Pertanyaan */
        .question-card {
            display: none;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 22px;
            box-shadow: 0 12px 32px rgba(108, 155, 207, 0.15);
            border: 1px solid #e3f2fd;
        }
        .question-card.active {
            display: block;
            animation: slideFadeIn 0.35s ease;
        }
        @keyframes slideFadeIn {
            from { opacity: 0; transform: translateX(16px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Input Biodata */
        .input-biodata {
            background-color: #f8fbff;
            border: 1.5px solid #e3f2fd;
            border-radius: 12px;
            padding: 12px 16px;
            color: #445566;
            font-size: 0.95rem;
            transition: all 0.2s ease-in-out;
        }
        .input-biodata:focus {
            background-color: #ffffff;
            border-color: #6c9bcf;
            box-shadow: 0 0 0 4px rgba(108, 155, 207, 0.12);
        }

        /* Grid Horizontal Sebaris ke Samping untuk Opsi Skala */
        .options-grid {
            display: grid;
            grid-template-columns: repeat(var(--cols, 5), minmax(0, 1fr));
            gap: 10px;
        }

        @media (max-width: 767.98px) {
            .options-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .option-item {
            display: flex;
        }

        .option-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            min-height: 76px;
            background-color: #ffffff;
            border: 1.5px solid #dcebfa;
            border-radius: 14px;
            padding: 12px 10px;
            cursor: pointer;
            user-select: none;
            transition: all 0.2s ease;
            color: #5b6b7c;
            font-size: 0.87rem;
            font-weight: 600;
            line-height: 1.35;
            gap: 6px;
        }

        .option-tile:hover {
            background-color: #eef6ff;
            border-color: #8cc5f8;
            color: #3a526a;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(108, 155, 207, 0.14);
        }

        .option-tile .check-indicator {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 1.5px solid #cde2f7;
            background-color: #f8fbff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: transparent;
            font-size: 0.78rem;
            transition: all 0.2s ease;
        }

        .option-radio:checked + .option-tile {
            background: linear-gradient(135deg, #6c9bcf 0%, #4e86c6 100%);
            border-color: #4e86c6;
            color: #ffffff;
            font-weight: 700;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(108, 155, 207, 0.38);
        }

        .option-radio:checked + .option-tile .check-indicator {
            background-color: rgba(255, 255, 255, 0.25);
            border-color: #ffffff;
            color: #ffffff;
        }

        .btn-custom {
            background: linear-gradient(135deg, #6c9bcf 0%, #5889c2 100%);
            color: white;
            border-radius: 50px;
            padding: 11px 28px;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-custom:hover {
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(108, 155, 207, 0.35);
        }
    </style>
</head>
<body>

    <!-- Animasi Loading -->
    <div id="loading-overlay">
        <div class="spinner-border" style="width: 3.5rem; height: 3.5rem; color: #6c9bcf;" role="status"></div>
        <h5 class="mt-3 fw-bold" style="color: #6c9bcf;">Memproses Penilaian Anda...</h5>
        <p class="text-muted small">Sedang menghitung menggunakan metode ELECTRE</p>
    </div>

    <!-- Top Navigasi -->
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex gap-2">
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ url('/admin') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill bg-white shadow-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Admin
                    </a>
                @endif

                @if(isset($editBiodata))
                    <a href="{{ url('/hasil') }}" class="btn btn-outline-primary btn-sm px-3 rounded-pill bg-white shadow-sm">
                        <i class="bi bi-arrow-left me-1"></i> Batal Edit & Kembali ke Hasil
                    </a>
                @endif
            </div>
            
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill bg-white shadow-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="container d-flex justify-content-center mb-5">
        <div class="col-lg-9 col-xl-8">
            
            <!-- Judul Halaman -->
            <div class="text-center mb-4">
                @if(isset($editBiodata))
                    <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold" style="background-color: #eef6fc; color: #6c9bcf; border: 1px solid #cde4f9;">
                        <i class="bi bi-pencil-square me-1"></i> Mode Edit Jawaban
                    </span>
                @endif
                <h3 class="fw-bold mb-1" style="color: #445566;">
                    {{ isset($editBiodata) ? 'Perbarui Jawaban Kuesioner' : 'Form Kuesioner Penilaian' }}
                </h3>
                <p class="text-muted small mb-0">Sistem Pendukung Keputusan Pemilihan Mata Kuliah &bull; Metode ELECTRE</p>
            </div>

            <!-- Kotak Langkah-Langkah Pengisian (Hanya Tampil Jika Diisi di Admin) -->
            @if(isset($panduan) && count($panduan) > 0)
            <div class="guide-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2 fw-bold" style="color: #445566;">
                        <i class="bi bi-info-circle-fill fs-5" style="color: #6c9bcf;"></i>
                        <span>Langkah-Langkah Pengisian Kuesioner</span>
                    </div>
                    <button class="btn btn-sm btn-light rounded-pill px-3 text-secondary border" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePanduan" aria-expanded="true">
                        <i class="bi bi-chevron-up" id="iconCollapsePanduan"></i>
                    </button>
                </div>

                <div class="collapse show" id="collapsePanduan">
                    <div class="d-flex flex-column gap-2 mt-3">
                        @foreach($panduan as $idx => $p)
                            <div class="d-flex align-items-start gap-2">
                                <span class="step-number-badge mt-1">{{ $idx + 1 }}</span>
                                <span class="small text-secondary" style="line-height: 1.55;">{{ $p->teks_panduan }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Indikator Progres Persentase Pengisian -->
            <div class="progress-wrapper mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold" id="step-badge" style="color: #445566;">
                        <i class="bi bi-person-badge me-1" style="color: #6c9bcf;"></i> Tahap 1: Data Diri Responden
                    </span>
                    <span class="badge rounded-pill px-3 py-1 fw-bold" id="progress-percent" style="background-color: #eef6fc; color: #6c9bcf;">
                        0% Terisi
                    </span>
                </div>
                <div class="progress progress-custom">
                    <div class="progress-bar progress-bar-custom" id="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-danger shadow-sm border-0 rounded-3">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger shadow-sm border-0 rounded-3">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/simpan-kuesioner') }}" id="form-kuesioner" novalidate>
                @csrf

                @if(isset($editBiodata))
                    <input type="hidden" name="nim_lama" value="{{ $editBiodata->nim }}">
                @endif

                <!-- STEP 0: CARD DATA DIRI RESPONDEN -->
                <div class="question-card p-4 p-md-5 mb-4 active" data-card="0" data-type="biodata">
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                        <div class="rounded-4 p-3 text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #6c9bcf 0%, #97D7FF 100%);">
                            <i class="bi bi-person-vcard fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Identitas Mahasiswa</small>
                            <h4 class="mb-0 fw-bold" style="color: #445566;">Data Diri Responden</h4>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold" style="color: #445566;">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control input-biodata progress-trigger"
                                   id="nama"
                                   name="nama"
                                   value="{{ old('nama', $editBiodata->nama ?? '') }}"
                                   placeholder="Masukkan nama lengkap Anda"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="nim" class="form-label fw-semibold" style="color: #445566;">
                                NIM (Nomor Induk Mahasiswa) <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control input-biodata progress-trigger"
                                   id="nim"
                                   name="nim"
                                   value="{{ old('nim', $editBiodata->nim ?? '') }}"
                                   placeholder="Masukkan NIM Anda"
                                   required>
                        </div>

                        <div class="mb-2">
                            <label for="semester" class="form-label fw-semibold" style="color: #445566;">
                                Semester <span class="text-danger">*</span>
                            </label>
                            @php $selectedSemester = old('semester', $editBiodata->semester ?? ''); @endphp
                            <select class="form-select input-biodata progress-trigger" id="semester" name="semester" required>
                                <option value="" {{ $selectedSemester == '' ? 'selected' : '' }} disabled>-- Pilih Semester Saat Ini --</option>
                                @for ($smt = 1; $smt <= 14; $smt++)
                                    <option value="{{ $smt }}" {{ $selectedSemester == $smt ? 'selected' : '' }}>
                                        Semester {{ $smt }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-custom btn-next px-4 shadow-sm">
                            Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 1..N: CARD PENILAIAN ALTERNATIF & KRITERIA -->
                @php $cardIndex = 1; @endphp
                @foreach ($alternatif as $a)
                    <div class="question-card p-4 p-md-5 mb-4" data-card="{{ $cardIndex }}" data-type="alternatif" data-alt-index="{{ $cardIndex }}">
                        
                        <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                            <div class="rounded-4 p-3 text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #6c9bcf 0%, #97D7FF 100%);">
                                <i class="bi bi-box fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="letter-spacing: 0.5px;">Alternatif {{ $cardIndex }} dari {{ count($alternatif) }}</small>
                                <h4 class="mb-0 fw-bold" style="color: #445566;">{{ $a->nama_alternatif }}</h4>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            @foreach ($kriteria as $index => $k)
                                @php
                                    $itemPertanyaan = $pertanyaan[$a->id . '-' . $k->id] ?? null;
                                    $selectedNilai = old("jawaban.{$a->id}.{$k->id}", $editJawaban[$a->id][$k->id] ?? null);
                                @endphp

                                <div class="mb-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa; font-size: 0.84rem;">
                                            <i class="bi bi-tag-fill me-1"></i> Kriteria {{ $index + 1 }}: {{ $k->nama_kriteria }}
                                        </span>
                                    </div>

                                    <label class="form-label fw-bold mb-3" style="color: #445566; font-size: 1.02rem; line-height: 1.55;">
                                        {{ $index + 1 }}.
                                        @if($itemPertanyaan)
                                            {{ $itemPertanyaan->teks_pertanyaan }}
                                        @else
                                            <span class="text-muted fst-italic fw-normal">(Pernyataan belum dibuat di sistem)</span>
                                        @endif
                                    </label>

                                    <!-- Daftar Pilihan Skala Sebaris ke Samping -->
                                    <div class="options-grid" style="--cols: {{ max(count($skala), 1) }};">
                                        @foreach ($skala as $s)
                                            @php $inputId = "alt{$a->id}-krit{$k->id}-val{$s->nilai}"; @endphp
                                            <div class="option-item">
                                                <input class="option-radio visually-hidden progress-trigger"
                                                       type="radio"
                                                       id="{{ $inputId }}"
                                                       name="jawaban[{{ $a->id }}][{{ $k->id }}]"
                                                       value="{{ $s->nilai }}"
                                                       {{ $selectedNilai == $s->nilai ? 'checked' : '' }}
                                                       required>
                                                <label class="option-tile" for="{{ $inputId }}">
                                                    <span class="check-indicator">
                                                        <i class="bi bi-check-lg"></i>
                                                    </span>
                                                    <span>{{ $s->keterangan }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                
                                @if (!$loop->last)
                                    <hr class="text-muted opacity-10 my-4">
                                @endif
                            @endforeach
                        </div>

                        <!-- Navigasi Card -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <button type="button" class="btn btn-outline-secondary px-4 rounded-pill btn-prev bg-white">
                                <i class="bi bi-arrow-left me-1"></i> Sebelumnya
                            </button>
                            
                            <div class="ms-auto">
                                @if($cardIndex < count($alternatif))
                                    <button type="button" class="btn btn-custom btn-next px-4 shadow-sm">
                                        Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-custom px-4 shadow-sm" style="background: linear-gradient(135deg, #5abaf5 0%, #439ee0 100%);">
                                        {{ isset($editBiodata) ? 'Simpan Perubahan' : 'Kirim Kuesioner' }} <i class="bi bi-check-circle ms-1"></i>
                                    </button>
                                @endif
                            </div>
                        </div>

                    </div>
                    @php $cardIndex++; @endphp
                @endforeach

            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 text-muted small">
        &copy; {{ date('Y') }} SPK ELECTRE - Sistem Pendukung Keputusan
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Navigasi, Validasi & Real-time Progress Bar -->
    <script>
        const cards = document.querySelectorAll('.question-card');
        const stepBadge = document.getElementById('step-badge');
        const progressBar = document.getElementById('progress-bar');
        const progressPercent = document.getElementById('progress-percent');
        const totalAlternatif = {{ count($alternatif) }};
        const totalPertanyaan = {{ count($alternatif) * count($kriteria) }};
        const totalItemWajib = 3 + totalPertanyaan;
        let currentCard = 0;

        const collapsePanduan = document.getElementById('collapsePanduan');
        const iconCollapse = document.getElementById('iconCollapsePanduan');
        if (collapsePanduan) {
            collapsePanduan.addEventListener('hide.bs.collapse', () => {
                iconCollapse.classList.replace('bi-chevron-up', 'bi-chevron-down');
            });
            collapsePanduan.addEventListener('show.bs.collapse', () => {
                iconCollapse.classList.replace('bi-chevron-down', 'bi-chevron-up');
            });
        }

        function updateProgress() {
            let terisi = 0;

            if (document.getElementById('nama').value.trim() !== '') terisi++;
            if (document.getElementById('nim').value.trim() !== '') terisi++;
            if (document.getElementById('semester').value !== '') terisi++;

            const soalTerjawab = document.querySelectorAll('.option-radio:checked').length;
            terisi += soalTerjawab;

            const persen = totalItemWajib > 0 ? Math.round((terisi / totalItemWajib) * 100) : 0;
            progressBar.style.width = persen + '%';
            progressBar.setAttribute('aria-valuenow', persen);
            progressPercent.textContent = persen + '% Terisi';
        }

        document.querySelectorAll('.progress-trigger').forEach(el => {
            el.addEventListener('input', updateProgress);
            el.addEventListener('change', updateProgress);
        });

        function updateStepIndicator() {
            const activeCard = cards[currentCard];
            if (activeCard.dataset.type === 'biodata') {
                stepBadge.innerHTML = '<i class="bi bi-person-badge me-1" style="color: #6c9bcf;"></i> Tahap 1: Data Diri Responden';
            } else {
                const altNum = activeCard.dataset.altIndex;
                stepBadge.innerHTML = `<i class="bi bi-ui-checks me-1" style="color: #6c9bcf;"></i> Penilaian Alternatif <strong>${altNum}</strong> dari <strong>${totalAlternatif}</strong>`;
            }
        }

        function validateActiveCard(activeCard) {
            if (activeCard.dataset.type === 'biodata') {
                const nama = activeCard.querySelector('#nama');
                const nim = activeCard.querySelector('#nim');
                const semester = activeCard.querySelector('#semester');

                if (!nama.value.trim()) {
                    alert('Mohon isi Nama Lengkap Anda terlebih dahulu!');
                    nama.focus();
                    return false;
                }
                if (!nim.value.trim()) {
                    alert('Mohon isi NIM Anda terlebih dahulu!');
                    nim.focus();
                    return false;
                }
                if (!semester.value) {
                    alert('Mohon pilih Semester Anda terlebih dahulu!');
                    semester.focus();
                    return false;
                }
                return true;
            }

            const radios = activeCard.querySelectorAll('input[type="radio"]');
            const nameGroups = new Set();
            radios.forEach(r => nameGroups.add(r.name));

            let allSelected = true;
            nameGroups.forEach(name => {
                const checked = activeCard.querySelector(`input[name="${name}"]:checked`);
                if (!checked) allSelected = false;
            });

            if (!allSelected) {
                alert('Mohon pilih jawaban untuk semua kriteria pada alternatif ini terlebih dahulu!');
                return false;
            }

            return true;
        }

        document.querySelectorAll('.btn-next').forEach(button => {
            button.addEventListener('click', function () {
                const activeCard = cards[currentCard];
                if (!validateActiveCard(activeCard)) return;

                cards[currentCard].classList.remove('active');
                currentCard++;
                cards[currentCard].classList.add('active');
                updateStepIndicator();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        document.querySelectorAll('.btn-prev').forEach(button => {
            button.addEventListener('click', function () {
                cards[currentCard].classList.remove('active');
                currentCard--;
                cards[currentCard].classList.add('active');
                updateStepIndicator();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        const form = document.getElementById('form-kuesioner');
        const overlay = document.getElementById('loading-overlay');

        form.addEventListener('submit', function (e) {
            const activeCard = cards[currentCard];
            if (!validateActiveCard(activeCard)) {
                e.preventDefault();
                return;
            }
            overlay.style.display = 'flex';
        });

        updateProgress();
    </script>
</body>
</html>