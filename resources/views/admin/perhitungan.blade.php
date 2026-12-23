@extends('layouts.admin')

@section('content')
    <!-- Script MathJax untuk merender rumus matematika -->
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1 fw-bold" style="color: #445566;">Detail Nilai & Perhitungan ELECTRE</h3>
            <p class="text-muted small mb-0">Rincian skor kuesioner dan 7 tahap perhitungan metode ELECTRE pribadi responden</p>
        </div>
        <a href="{{ url('/admin/responden') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 bg-white shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Responden
        </a>
    </div>

    <!-- ================= BIODATA & MATRIKS NILAI AWAL (X) ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">
                <i class="bi bi-person-vcard me-2"></i> Biodata & Matriks Nilai Awal Responden (X)
            </h5>
            <span class="badge rounded-pill px-3 py-1" style="background-color: #f4f9fd; color: #6c9bcf; border: 1px solid #d0e6fa;">
                Perhitungan Pribadi
            </span>
        </div>
        <div class="card-body p-4">
            @if(isset($responden))
            <div class="p-3 rounded-3 mb-4 d-flex flex-wrap gap-4 justify-content-between align-items-center" style="background-color: #f4f9fd; border: 1px solid #d0e6fa;">
                <div class="d-flex flex-wrap gap-4">
                    <div>
                        <small class="text-muted d-block">Nama Mahasiswa</small>
                        <strong style="color: #445566;">{{ $responden->nama }}</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block">NIM</small>
                        <strong style="color: #445566;">{{ $responden->nim }}</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block">Semester</small>
                        <strong style="color: #6c9bcf;">{{ $responden->semester !== '-' ? 'Semester ' . $responden->semester : '-' }}</strong>
                    </div>
                </div>
                @if(!empty($responden->waktu))
                <div class="text-muted small">
                    <i class="bi bi-clock me-1"></i> Diisi pada: {{ \Carbon\Carbon::parse($responden->waktu)->format('d M Y, H:i') }}
                </div>
                @endif
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead style="background-color: #f4f9fd; color: #445566;">
                        <tr>
                            <th class="text-start">Alternatif Mata Kuliah</th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->nama_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $a)
                        <tr>
                            <td class="text-start fw-medium">{{ $a->nama_alternatif }}</td>
                            @foreach($kriteria as $k)
                                <td>
                                    <span class="badge bg-light text-dark border px-3 py-1 fw-bold">
                                        {{ $matriks_x[$a->id][$k->id] ?? 0 }}
                                    </span>
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= HASIL AKHIR ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;"><i class="bi bi-trophy me-2"></i> Hasil Akhir Rekomendasi (Eliminasi Less Favorable)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead style="background-color: #f4f9fd; color: #445566;">
                        <tr>
                            <th style="width:100px">Peringkat</th>
                            <th class="text-start">Nama Alternatif</th>
                            <th style="width:220px">Skor Dominasi (Matriks E)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tahap_7_hasil_akhir as $index => $hasil)
                        <tr class="{{ $index === 0 ? 'fw-bold' : '' }}" style="{{ $index === 0 ? 'background-color: rgba(108, 155, 207, 0.1);' : '' }}">
                            <td>
                                @if($index === 0)
                                    <span class="badge bg-success rounded-pill px-3">1</span>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>
                            <td class="text-start fw-medium">
                                {{ $hasil['nama'] }}
                                @if($index === 0)
                                    <span class="badge rounded-pill ms-2 px-2 py-1" style="background-color: #6c9bcf; color: white; font-size: 0.72rem;">
                                        Rekomendasi Utama
                                    </span>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border px-3">{{ $hasil['skor_dominasi'] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 text-muted small bg-light border-top">
                * Alternatif dengan skor dominasi tertinggi merupakan pilihan mata kuliah terbaik bagi responden ini berdasarkan matriks agregat dominan (E).
            </div>
        </div>
    </div>

    <!-- ================= TAHAP 1 ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">1. Matriks Normalisasi (R)</h5>
        </div>
        <div class="card-body p-4">
            <p class="mb-2"><strong>Tujuan tahap ini:</strong> menyetarakan skala matriks awal responden dengan membagi nilainya dengan <strong>akar dari jumlah kuadrat</strong> setiap kolom kriteria.</p>
            <p class="mb-3">$$ r_{ij} = \frac{x_{ij}}{\sqrt{\sum_{i=1}^{m} x_{ij}^{2}}} $$</p>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f4f9fd; color: #445566;">
                        <tr>
                            <th>Alternatif</th>
                            @foreach($kriteria as $k)
                                <th class="text-center">{{ $k->nama_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $a)
                        <tr>
                            <td class="fw-medium">{{ $a->nama_alternatif }}</td>
                            @foreach($kriteria as $k)
                                <td class="text-center">{{ $tahap_1_normalisasi_r[$a->id][$k->id] ?? 0 }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= TAHAP 2 ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">2. Matriks Normalisasi Terbobot (V)</h5>
        </div>
        <div class="card-body p-4">
            <p class="mb-2"><strong>Tujuan tahap ini:</strong> mengalikan matriks normalisasi (R) dengan <strong>bobot preferensi</strong> tiap kriteria.</p>
            <p class="mb-3">$$ v_{ij} = w_{j} \cdot r_{ij} $$</p>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f4f9fd; color: #445566;">
                        <tr>
                            <th>Alternatif</th>
                            @foreach($kriteria as $k)
                                <th class="text-center">
                                    {{ $k->nama_kriteria }}<br>
                                    <small class="text-muted fw-normal">(w={{ $k->bobot }})</small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $a)
                        <tr>
                            <td class="fw-medium">{{ $a->nama_alternatif }}</td>
                            @foreach($kriteria as $k)
                                <td class="text-center">{{ $tahap_2_pembobotan_v[$a->id][$k->id] ?? 0 }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= TAHAP 3 ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">3. Matriks Concordance (C)</h5>
        </div>
        <div class="card-body p-4">
            <p class="mb-2"><strong>Tujuan tahap ini:</strong> menghitung indeks kesesuaian dari pasangan alternatif k dan l. Nilai didapat dari <strong>jumlah bobot kriteria</strong> dimana alternatif k lebih baik atau sama dengan l.</p>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead style="background-color: #f4f9fd; color: #445566;">
                        <tr>
                            <th>Alternatif</th>
                            @foreach($alternatif as $a_col)
                                <th>{{ $a_col->nama_alternatif }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $a_row)
                        <tr>
                            <td class="fw-bold text-start ps-4" style="background-color: #f4f9fd;">{{ $a_row->nama_alternatif }}</td>
                            @foreach($alternatif as $a_col)
                                <td>
                                    @if($a_row->id == $a_col->id)
                                        <span class="text-muted">-</span>
                                    @else
                                        {{ $tahap_3_matriks_c[$a_row->id][$a_col->id] ?? 0 }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= TAHAP 4 ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">4. Matriks Discordance (D)</h5>
        </div>
        <div class="card-body p-4">
            <p class="mb-2"><strong>Tujuan tahap ini:</strong> menghitung ketidaksesuaian antar alternatif, berbanding terbalik dengan concordance.</p>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead style="background-color: #f4f9fd; color: #445566;">
                        <tr>
                            <th>Alternatif</th>
                            @foreach($alternatif as $a_col)
                                <th>{{ $a_col->nama_alternatif }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $a_row)
                        <tr>
                            <td class="fw-bold text-start ps-4" style="background-color: #f4f9fd;">{{ $a_row->nama_alternatif }}</td>
                            @foreach($alternatif as $a_col)
                                <td>
                                    @if($a_row->id == $a_col->id)
                                        <span class="text-muted">-</span>
                                    @else
                                        {{ $tahap_4_matriks_d[$a_row->id][$a_col->id] ?? 0 }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= TAHAP 5 ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">5. Matriks Dominan Concordance (F) & Discordance (G)</h5>
        </div>
        <div class="card-body p-4">
            <div class="alert bg-light border mb-4">
                <strong>Threshold C:</strong> {{ $tahap_5_threshold['c'] }} &nbsp;|&nbsp; <strong>Threshold D:</strong> {{ $tahap_5_threshold['d'] }}<br>
                <small class="text-muted">Angka <strong>1</strong> berarti memenuhi syarat threshold, <strong>0</strong> berarti tidak.</small>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-3" style="color: #445566;">Matriks F (Concordance)</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead style="background-color: #f4f9fd; color: #445566;">
                                <tr>
                                    <th>Alternatif</th>
                                    @foreach($alternatif as $a_col)
                                        <th>{{ $a_col->nama_alternatif }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alternatif as $a_row)
                                <tr>
                                    <td class="fw-bold text-start ps-3" style="background-color: #f4f9fd;">{{ $a_row->nama_alternatif }}</td>
                                    @foreach($alternatif as $a_col)
                                        <td>
                                            @if($a_row->id == $a_col->id)
                                                <span class="text-muted">-</span>
                                            @else
                                                <span class="badge {{ ($tahap_5_dominan_f[$a_row->id][$a_col->id] ?? 0) == 1 ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $tahap_5_dominan_f[$a_row->id][$a_col->id] ?? 0 }}
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6 mt-4 mt-md-0">
                    <h6 class="fw-bold mb-3" style="color: #445566;">Matriks G (Discordance)</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead style="background-color: #f4f9fd; color: #445566;">
                                <tr>
                                    <th>Alternatif</th>
                                    @foreach($alternatif as $a_col)
                                        <th>{{ $a_col->nama_alternatif }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alternatif as $a_row)
                                <tr>
                                    <td class="fw-bold text-start ps-3" style="background-color: #f4f9fd;">{{ $a_row->nama_alternatif }}</td>
                                    @foreach($alternatif as $a_col)
                                        <td>
                                            @if($a_row->id == $a_col->id)
                                                <span class="text-muted">-</span>
                                            @else
                                                <span class="badge {{ ($tahap_5_dominan_g[$a_row->id][$a_col->id] ?? 0) == 1 ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $tahap_5_dominan_g[$a_row->id][$a_col->id] ?? 0 }}
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= TAHAP 6 ================= -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold" style="color: #6c9bcf;">6. Agregat Dominan Matriks (E)</h5>
        </div>
        <div class="card-body p-4">
            <p class="mb-2"><strong>Tujuan tahap ini:</strong> mengalikan matriks dominan Concordance (F) dengan Discordance (G). Matriks ini akan menentukan alternatif mana yang mendominasi alternatif lain.</p>
            <p class="mb-3">$$ E_{kl} = F_{kl} \times G_{kl} $$</p>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead style="background-color: #f4f9fd; color: #445566;">
                        <tr>
                            <th>Alternatif</th>
                            @foreach($alternatif as $a_col)
                                <th>{{ $a_col->nama_alternatif }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $a_row)
                        <tr>
                            <td class="fw-bold text-start ps-4" style="background-color: #f4f9fd;">{{ $a_row->nama_alternatif }}</td>
                            @foreach($alternatif as $a_col)
                                <td>
                                    @if($a_row->id == $a_col->id)
                                        <span class="text-muted">-</span>
                                    @else
                                        <span class="badge {{ ($tahap_6_agregat_e[$a_row->id][$a_col->id] ?? 0) == 1 ? 'bg-primary' : 'bg-light text-dark border' }}">
                                            {{ $tahap_6_agregat_e[$a_row->id][$a_col->id] ?? 0 }}
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection