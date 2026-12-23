<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Skala;
use App\Models\Pertanyaan;
use App\Models\HasilKuesioner;
use App\Models\Panduan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class ElectreController extends Controller
{
    // 1. Tampilkan Halaman Kuesioner Baru
    public function kuesioner()
    {
        $alternatif = Alternatif::all();
        $kriteria = Kriteria::all();
        $skala = Skala::orderBy('nilai', 'asc')->get();
        $panduan = Panduan::orderBy('urutan', 'asc')->get();

        $pertanyaan = Pertanyaan::all()->keyBy(function ($item) {
            return $item->alternatif_id . '-' . $item->kriteria_id;
        });

        return view('user.kuesioner', compact('alternatif', 'kriteria', 'skala', 'pertanyaan', 'panduan'));
    }

    // 2. Tampilkan Halaman Edit Jawaban Kuesioner Responden
    public function editKuesioner()
    {
        $alternatif = Alternatif::all();
        $kriteria = Kriteria::all();
        $skala = Skala::orderBy('nilai', 'asc')->get();
        $panduan = Panduan::orderBy('urutan', 'asc')->get();

        $pertanyaan = Pertanyaan::all()->keyBy(function ($item) {
            return $item->alternatif_id . '-' . $item->kriteria_id;
        });

        $nim = session('responden_nim');
        $user_id = session('responden_user_id');

        $query = DB::table('hasil_kuesioners');
        if (!empty($nim)) {
            $query->where('nim', $nim);
        } elseif (!empty($user_id)) {
            $query->where('user_id', $user_id);
        } else {
            $last = DB::table('hasil_kuesioners')->orderBy('id', 'desc')->first();
            if (!$last) {
                return redirect('/')->with('error', 'Belum ada data kuesioner untuk diedit.');
            }
            if (!empty($last->nim)) {
                $query->where('nim', $last->nim);
            } else {
                $query->where('user_id', $last->user_id)->whereNull('nim');
            }
        }

        $q_hasil = $query->get();

        if ($q_hasil->isEmpty()) {
            return redirect('/')->with('error', 'Data jawaban tidak ditemukan, silakan isi kuesioner baru.');
        }

        $firstRow = $q_hasil->first();
        $editBiodata = (object) [
            'nama' => $firstRow->nama ?? '',
            'nim' => $firstRow->nim ?? '',
            'semester' => $firstRow->semester ?? '',
        ];

        $editJawaban = [];
        foreach ($q_hasil as $row) {
            $editJawaban[$row->alternatif_id][$row->kriteria_id] = $row->nilai;
        }

        return view('user.kuesioner', compact(
            'alternatif',
            'kriteria',
            'skala',
            'pertanyaan',
            'panduan',
            'editBiodata',
            'editJawaban'
        ));
    }

    // 3. Simpan Biodata & Jawaban Kuesioner (Baru maupun Hasil Edit)
    public function simpanKuesioner(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:30',
            'semester' => 'required',
            'jawaban' => 'required|array',
        ]);

        $user_id = Auth::id();
        $nim = trim($request->nim);

        // Jika dalam mode edit dan NIM diubah, hapus data NIM lama agar tidak terjadi duplikasi
        if ($request->filled('nim_lama') && trim($request->nim_lama) !== $nim) {
            DB::table('hasil_kuesioners')
                ->where('user_id', $user_id)
                ->where('nim', trim($request->nim_lama))
                ->delete();
        }

        foreach ($request->jawaban as $alternatif_id => $kriteria_data) {
            foreach ($kriteria_data as $kriteria_id => $nilai) {
                HasilKuesioner::updateOrCreate(
                    [
                        'user_id' => $user_id,
                        'nim' => $nim,
                        'alternatif_id' => $alternatif_id,
                        'kriteria_id' => $kriteria_id,
                    ],
                    [
                        'nama' => trim($request->nama),
                        'semester' => $request->semester,
                        'nilai' => $nilai,
                    ]
                );
            }
        }

        session([
            'responden_nim' => $nim,
            'responden_user_id' => $user_id,
        ]);

        return redirect('/hasil');
    }

    // 4. Halaman Hasil Rekomendasi Pribadi untuk User
    public function hasil()
    {
        $kriteria = Kriteria::all();
        $alternatif = Alternatif::all();

        if ($kriteria->isEmpty() || $alternatif->isEmpty()) {
            return redirect('/')->with('error', 'Data masih kosong!');
        }

        $nim = session('responden_nim');
        $user_id = session('responden_user_id');

        $query = DB::table('hasil_kuesioners');
        if (!empty($nim)) {
            $query->where('nim', $nim);
        } elseif (!empty($user_id)) {
            $query->where('user_id', $user_id);
        } else {
            $last = DB::table('hasil_kuesioners')->orderBy('id', 'desc')->first();
            if (!$last) {
                return redirect('/')->with('error', 'Belum ada data kuesioner yang diisi!');
            }
            if (!empty($last->nim)) {
                $query->where('nim', $last->nim);
            } else {
                $query->where('user_id', $last->user_id)->whereNull('nim');
            }
        }

        $q_hasil = $query->get();

        if ($q_hasil->isEmpty()) {
            return redirect('/')->with('error', 'Data jawaban Anda tidak ditemukan, silakan isi kuesioner.');
        }

        $firstRow = $q_hasil->first();
        $responden = (object) [
            'nama' => $firstRow->nama ?? 'Responden',
            'nim' => $firstRow->nim ?? '-',
            'semester' => $firstRow->semester ?? '-',
        ];

        $matriks_x = [];
        foreach ($alternatif as $a) {
            foreach ($kriteria as $k) {
                $matriks_x[$a->id][$k->id] = 0;
            }
        }
        foreach ($q_hasil as $row) {
            $matriks_x[$row->alternatif_id][$row->kriteria_id] = (float) $row->nilai;
        }

        $payload_matriks_x = new \stdClass();
        foreach ($matriks_x as $a_id => $k_vals) {
            $payload_matriks_x->{$a_id} = (object) $k_vals;
        }

        $payload = [
            'kriteria' => $kriteria->toArray(),
            'alternatif' => $alternatif->toArray(),
            'matriks_x' => $payload_matriks_x
        ];

        try {
            $response = Http::post('http://127.0.0.1:8001/hitung-electre', $payload);
            $hasil_python = $response->json();

            if (!is_array($hasil_python)) {
                $hasil_python = [];
            }
        } catch (\Exception $e) {
            dd('Server Python (Uvicorn) belum menyala! Error: ' . $e->getMessage());
        }

        $data_ke_view = array_merge([
            'responden' => $responden,
            'kriteria' => $kriteria,
            'alternatif' => $alternatif,
        ], $hasil_python);

        return view('user.hasil', $data_ke_view);
    }
}