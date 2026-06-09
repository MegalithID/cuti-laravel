<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    /**
     * Menampilkan form penilaian untuk pegawai tertentu.
     */
    public function create($user_id)
    {
        $pegawai = User::findOrFail($user_id);
        
        // PROTEKSI: Pastikan yang menilai adalah atasan langsungnya
        if ($pegawai->atasan_id !== Auth::id()) {
            abort(403, 'Anda bukan atasan langsung dari pegawai ini.');
        }

        return view('penilaian.create', compact('pegawai'));
    }

    /**
     * Proses kalkulasi dan penyimpanan data penilaian.
     */
    public function store(Request $request, $user_id)
    {
        $pegawai = User::findOrFail($user_id);

        // 1. Validasi Input Dasar
        $request->validate([
            'periode_bulan' => 'required|string',
            'periode_tahun' => 'required|numeric',
            'skor_a' => 'required|array|size:10',
            'skor_b' => 'required|array|size:10',
            'skor_c' => 'required|array|size:10',
            'skor_d' => 'required|array|size:10',
            'skor_e' => 'required|array|size:10',
            'skor_f' => 'required|array|size:10',
            'skor_g' => 'required|array|size:10',
        ]);

        $bobot_perilaku = 1.5; 
        $bobot_kpi = 1;        
        $hitungSubTotal = function ($skor_array) use ($bobot_perilaku) {
            $total = 0;
            foreach ($skor_array as $skor) {
                $total += ($skor / 5) * $bobot_perilaku;
            }
            return $total;
        };

        // 3. Kalkulasi Kategori A sampai F
        $total_a = $hitungSubTotal($request->skor_a);
        $total_b = $hitungSubTotal($request->skor_b);
        $total_c = $hitungSubTotal($request->skor_c);
        $total_d = $hitungSubTotal($request->skor_d);
        $total_e = $hitungSubTotal($request->skor_e);
        $total_f = $hitungSubTotal($request->skor_f);

        $total_g = 0;
        foreach ($request->skor_g as $capaian) {
            $total_g += ($capaian / 100) * $bobot_kpi;
        }

        // 5. Total Keseluruhan
        $total_keseluruhan = $total_a + $total_b + $total_c + $total_d + $total_e + $total_f + $total_g;

        // 6. Penentuan Grade Berdasarkan Standar RS
        $grade_huruf = 'Sangat Kurang';
        if ($total_keseluruhan >= 90) {
            $grade_huruf = 'Sangat Baik';
        } elseif ($total_keseluruhan >= 76) {
            $grade_huruf = 'Baik';
        } elseif ($total_keseluruhan >= 70) {
            $grade_huruf = 'Sedang';
        } elseif ($total_keseluruhan >= 60) {
            $grade_huruf = 'Kurang';
        }

        // 7. Simpan Seluruh Rincian Jawaban ke JSON
        $detail_skor = [
            'A' => $request->skor_a,
            'B' => $request->skor_b,
            'C' => $request->skor_c,
            'D' => $request->skor_d,
            'E' => $request->skor_e,
            'F' => $request->skor_f,
            'G' => $request->skor_g,
        ];

        // 8. Simpan ke Database
        Penilaian::create([
            'user_id' => $pegawai->id,
            'penilai_id' => Auth::id(),
            'periode_bulan' => $request->periode_bulan,
            'periode_tahun' => $request->periode_tahun,
            
            'total_a_kedisiplinan' => $total_a,
            'total_b_kerjasama' => $total_b,
            'total_c_integritas' => $total_c,
            'total_d_skill' => $total_d,
            'total_e_prestasi' => $total_e,
            'total_f_tanggung_jawab' => $total_f,
            'total_g_kpi_unit' => $total_g,
            
            'total_keseluruhan' => $total_keseluruhan,
            'grade_huruf' => $grade_huruf,
            
            'kelebihan_pegawai' => $request->kelebihan_pegawai,
            'aspek_peningkatan' => $request->aspek_peningkatan,
            'rekomendasi_tindak_lanjut' => $request->rekomendasi_tindak_lanjut,
            
            'detail_skor' => $detail_skor, 
            'status' => 'final'
        ]);

        return redirect()->route('penilaian.bawahan')->with('success', 'Penilaian kinerja untuk ' . $pegawai->name . ' berhasil disimpan!');
    }

    public function show($id)
    {

        $penilaian = Penilaian::with(['pegawai', 'penilai'])->findOrFail($id);
        
        return view('penilaian.show', compact('penilaian'));
    }

    public function indexBawahan()
    {

        $atasan = Auth::user();
        $bawahans = $atasan->bawahan()->get(); 

        return view('penilaian.bawahan', compact('bawahans'));
    }

    
    public function laporanSdm()
    {
    
        $penilaians = Penilaian::with(['pegawai', 'penilai'])
                        ->where('status', 'final')
                        ->latest()
                        ->get();
                        
        return view('penilaian.laporan_sdm', compact('penilaians'));
    }
}