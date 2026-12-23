<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Skala;
use App\Models\Pertanyaan;
use App\Models\Panduan;

class MasterController extends Controller
{
    /**
     * Helper privat untuk mengambil & mengelompokkan data jawaban per responden
     */
    private function getDataResponden()
    {
        $semua_jawaban = DB::table('hasil_kuesioners')
                            ->orderBy('id', 'desc')
                            ->get();

        $responden = [];
        $jawaban_responden = [];

        foreach ($semua_jawaban as $row) {
            // Kunci unik berdasarkan NIM (atau user_id untuk data lama sebelum kolom NIM dibuat)
            $key = !empty($row->nim) ? 'nim_' . $row->nim : 'user_' . $row->user_id;

            if (!isset($responden[$key])) {
                $responden[$key] = (object) [
                    'key' => $key,
                    'user_id' => $row->user_id,
                    'nama' => $row->nama ?? 'Responden (User ID: ' . $row->user_id . ')',
                    'nim' => $row->nim ?? '-',
                    'semester' => $row->semester ?? '-',
                    'waktu' => $row->created_at,
                ];
            }

            $jawaban_responden[$key][$row->alternatif_id][$row->kriteria_id] = $row->nilai;
        }

        return [$responden, $jawaban_responden];
    }

    // ==========================================
    // BAGIAN DASHBOARD UTAMA ADMIN
    // ==========================================
    public function index()
    {
        $kriteria = Kriteria::all();
        $alternatif = Alternatif::all();
        $skala = Skala::orderBy('nilai', 'asc')->get();

        $total_alternatif = $alternatif->count();
        $total_kriteria = $kriteria->count();

        [$responden, $jawaban_responden] = $this->getDataResponden();
        $total_responden = count($responden);

        return view('admin.index', compact(
            'kriteria',
            'alternatif',
            'skala',
            'total_alternatif',
            'total_kriteria',
            'total_responden',
            'responden',
            'jawaban_responden'
        ));
    }

    // ==========================================
    // BAGIAN MENU KHUSUS DATA RESPONDEN & DETAIL PERHITUNGAN PRIBADI
    // ==========================================
    public function indexResponden()
    {
        $kriteria = Kriteria::all();
        $alternatif = Alternatif::all();

        [$responden, $jawaban_responden] = $this->getDataResponden();

        return view('admin.responden', compact(
            'kriteria',
            'alternatif',
            'responden',
            'jawaban_responden'
        ));
    }

    public function detailResponden(Request $request)
    {
        $kriteria = Kriteria::all();
        $alternatif = Alternatif::all();

        if ($kriteria->isEmpty() || $alternatif->isEmpty()) {
            return redirect('/admin/responden')->with('error', 'Data Kriteria atau Alternatif masih kosong!');
        }

        $nim = $request->query('nim');
        $user_id = $request->query('user_id');

        $query = DB::table('hasil_kuesioners');
        if (!empty($nim) && $nim !== '-') {
            $query->where('nim', $nim);
        } else {
            $query->where('user_id', $user_id)->whereNull('nim');
        }

        $q_hasil = $query->get();

        if ($q_hasil->isEmpty()) {
            return redirect('/admin/responden')->with('error', 'Data penilaian responden tidak ditemukan!');
        }

        $firstRow = $q_hasil->first();
        $responden = (object) [
            'nama' => $firstRow->nama ?? 'Responden (User ID: ' . $firstRow->user_id . ')',
            'nim' => $firstRow->nim ?? '-',
            'semester' => $firstRow->semester ?? '-',
            'waktu' => $firstRow->created_at,
        ];

        // Matriks X pribadi khusus milik 1 responden ini saja (bukan akumulatif)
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

            if (!$response->successful()) {
                dd([
                    'PESAN' => 'Error dari sistem Python (FastAPI)!',
                    'STATUS_CODE' => $response->status(),
                    'DETAIL_ERROR' => $response->json() ?? $response->body()
                ]);
            }

            $hasil_python = $response->json();

            if (!is_array($hasil_python)) {
                dd('ERROR: Python tidak mengembalikan format JSON yang benar.', $response->body());
            }
        } catch (\Exception $e) {
            dd('Server Python (Uvicorn) belum menyala! Error: ' . $e->getMessage());
        }

        $data_ke_view = array_merge([
            'kriteria' => $kriteria,
            'alternatif' => $alternatif,
            'matriks_x' => $matriks_x,
            'responden' => $responden,
            'total_alternatif' => count($alternatif),
            'total_kriteria' => count($kriteria),
            'total_responden' => 1
        ], $hasil_python);

        return view('admin.perhitungan', $data_ke_view);
    }

    public function destroyResponden(Request $request)
    {
        if ($request->filled('nim') && $request->nim !== '-') {
            DB::table('hasil_kuesioners')
                ->where('nim', $request->nim)
                ->delete();
        } else {
            DB::table('hasil_kuesioners')
                ->where('user_id', $request->user_id)
                ->whereNull('nim')
                ->delete();
        }

        return redirect()->back()->with('success', 'Data responden berhasil dihapus!');
    }

    // ==========================================
    // BAGIAN ALTERNATIF
    // ==========================================
    public function halamanAlternatif()
    {
        $alternatif = Alternatif::all();
        return view('admin.alternatif', compact('alternatif'));
    }

    public function storeAlternatif(Request $request)
    {
        $request->validate(['nama_alternatif' => 'required']);

        Alternatif::create([
            'nama_alternatif' => $request->nama_alternatif
        ]);

        return redirect()->back()->with('success', 'Data alternatif berhasil ditambahkan!');
    }

    public function updateAlternatif(Request $request, $id)
    {
        $request->validate(['nama_alternatif' => 'required']);

        $alternatif = Alternatif::findOrFail($id);
        $alternatif->update([
            'nama_alternatif' => $request->nama_alternatif
        ]);

        return redirect()->back()->with('success', 'Data alternatif berhasil diperbarui!');
    }

    public function destroyAlternatif($id)
    {
        $alternatif = Alternatif::findOrFail($id);
        $alternatif->delete();

        return redirect()->back()->with('success', 'Data alternatif berhasil dihapus!');
    }

    // ==========================================
    // BAGIAN KRITERIA
    // ==========================================
    public function indexKriteria()
    {
        $kriteria = Kriteria::all();
        return view('admin.kriteria', compact('kriteria'));
    }

    public function storeKriteria(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'jenis' => 'required',
            'bobot' => 'required|numeric'
        ]);

        Kriteria::create([
            'nama_kriteria' => $request->nama_kriteria,
            'jenis' => $request->jenis,
            'bobot' => $request->bobot
        ]);

        return redirect()->back()->with('success', 'Data kriteria berhasil ditambahkan!');
    }

    public function updateKriteria(Request $request, $id)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'jenis' => 'required',
            'bobot' => 'required|numeric'
        ]);

        $kriteria = Kriteria::findOrFail($id);
        $kriteria->update([
            'nama_kriteria' => $request->nama_kriteria,
            'jenis' => $request->jenis,
            'bobot' => $request->bobot
        ]);

        return redirect()->back()->with('success', 'Data kriteria berhasil diperbarui!');
    }

    public function destroyKriteria($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->back()->with('success', 'Data kriteria berhasil dihapus!');
    }

    // ==========================================
    // BAGIAN DATA KUESIONER (PANDUAN, PERTANYAAN & SKALA)
    // ==========================================
    public function indexKuesioner()
    {
        $pertanyaan = Pertanyaan::with(['alternatif', 'kriteria'])->get();
        $alternatif = Alternatif::all();
        $kriteria = Kriteria::all();
        $skala = Skala::orderBy('nilai', 'asc')->get();
        $panduan = Panduan::orderBy('urutan', 'asc')->get();

        return view('admin.data_kuesioner', compact('pertanyaan', 'alternatif', 'kriteria', 'skala', 'panduan'));
    }

    public function storePanduan(Request $request)
    {
        $request->validate([
            'urutan' => 'required|numeric',
            'teks_panduan' => 'required|string'
        ]);

        Panduan::create([
            'urutan' => $request->urutan,
            'teks_panduan' => $request->teks_panduan
        ]);

        return redirect('/admin/data-kuesioner')->with('success', 'Langkah panduan berhasil ditambahkan!');
    }

    public function updatePanduan(Request $request, $id)
    {
        $request->validate([
            'urutan' => 'required|numeric',
            'teks_panduan' => 'required|string'
        ]);

        $panduan = Panduan::findOrFail($id);
        $panduan->update([
            'urutan' => $request->urutan,
            'teks_panduan' => $request->teks_panduan
        ]);

        return redirect('/admin/data-kuesioner')->with('success', 'Langkah panduan berhasil diperbarui!');
    }

    public function destroyPanduan($id)
    {
        $panduan = Panduan::findOrFail($id);
        $panduan->delete();

        return redirect('/admin/data-kuesioner')->with('success', 'Langkah panduan berhasil dihapus!');
    }

    public function storePertanyaan(Request $request)
    {
        $request->validate([
            'alternatif_id' => 'required',
            'kriteria_id' => 'required',
            'teks_pertanyaan' => 'required|string'
        ]);

        Pertanyaan::create([
            'alternatif_id' => $request->alternatif_id,
            'kriteria_id' => $request->kriteria_id,
            'teks_pertanyaan' => $request->teks_pertanyaan
        ]);

        return redirect('/admin/data-kuesioner')->with('success', 'Pernyataan berhasil ditambahkan!');
    }

    public function updatePertanyaan(Request $request, $id)
    {
        $request->validate([
            'alternatif_id' => 'required',
            'kriteria_id' => 'required',
            'teks_pertanyaan' => 'required|string'
        ]);

        $pertanyaan = Pertanyaan::findOrFail($id);
        $pertanyaan->update([
            'alternatif_id' => $request->alternatif_id,
            'kriteria_id' => $request->kriteria_id,
            'teks_pertanyaan' => $request->teks_pertanyaan
        ]);

        return redirect('/admin/data-kuesioner')->with('success', 'Pernyataan berhasil diperbarui!');
    }

    public function destroyPertanyaan($id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $pertanyaan->delete();

        return redirect('/admin/data-kuesioner')->with('success', 'Pernyataan berhasil dihapus!');
    }

    // ==========================================
    // BAGIAN SKALA KUESIONER
    // ==========================================
    public function storeSkala(Request $request)
    {
        $request->validate([
            'nilai' => 'required|numeric',
            'keterangan' => 'required'
        ]);

        Skala::create([
            'nilai' => $request->nilai,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->back()->with('success', 'Data skala berhasil ditambahkan!');
    }

    public function updateSkala(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|numeric',
            'keterangan' => 'required'
        ]);

        $skala = Skala::findOrFail($id);
        $skala->update([
            'nilai' => $request->nilai,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->back()->with('success', 'Data skala berhasil diperbarui!');
    }

    public function destroySkala($id)
    {
        $skala = Skala::findOrFail($id);
        $skala->delete();

        return redirect()->back()->with('success', 'Data skala kuesioner berhasil dihapus!');
    }

    // ==========================================
    // BAGIAN PENGATURAN SISTEM (AKUN ADMIN & USER)
    // ==========================================
    public function pengaturan()
    {
        $admins = User::where('role', 'admin')->get();
        $users = User::where('role', 'user')->get();

        return view('admin.pengaturan', compact('admins', 'users'));
    }

    public function updateAkun(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/admin/pengaturan')->with('success', 'Akun ' . strtoupper($user->role) . ' berhasil diperbarui!');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect('/admin/pengaturan')->with('success', 'Akun User (Responden) baru berhasil dibuat!');
    }
}