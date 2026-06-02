<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\User;
use App\Models\CutiLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\CutiDisetujuiMail;
use App\Mail\CutiNotificationMail; 

class CutiController extends Controller
{
    // --- FUNGSI HELPER UNTUK MENGIRIM EMAIL BERANTAI ---
    private function sendNotificationEmail($cuti)
    {
        try {
            if ($cuti->status === 'menunggu_atasan' && $cuti->approver_id) {
                $atasan = User::find($cuti->approver_id);
                if ($atasan && !empty($atasan->email)) {
                    Mail::to($atasan->email)->send(new CutiNotificationMail($cuti));
                }
            } elseif ($cuti->status === 'menunggu_sdm') {
                $sdms = User::where('role', 'sdm')->pluck('email');
                if ($sdms->isNotEmpty()) {
                    Mail::to($sdms)->send(new CutiNotificationMail($cuti));
                }
            }
        } catch (\Exception $e) {
            // Abaikan jika error agar aplikasi tidak crash
        }
    }

    public function create()
    {
        return view('cuti.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'alamat_selama_cuti' => 'nullable|string|max:255',
            'jenis_cuti'         => 'required|string|max:100', 
            'lama_cuti'          => 'required|integer|min:1',
            'satuan_waktu'       => 'required|in:hari,bulan',
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $user = Auth::user();
        $jenisCuti = strtolower($request->jenis_cuti);

        // Cek Sisa Cuti
        if ($jenisCuti === 'tahunan') {
            if ($request->lama_cuti > $user->sisa_cuti) {
                return redirect()->back()->withInput()->withErrors(['lama_cuti' => "Pengajuan ditolak! Sisa cuti tahunan Anda tinggal {$user->sisa_cuti} hari."]);
            }
        } elseif ($jenisCuti === 'menikah') {
            if ($request->lama_cuti > 3) return redirect()->back()->withInput()->withErrors(['lama_cuti' => "Batas maksimal Cuti Menikah adalah 3 hari."]);
        } elseif ($jenisCuti === 'melahirkan') {
            if ($request->lama_cuti > 90) return redirect()->back()->withInput()->withErrors(['lama_cuti' => "Batas maksimal Cuti Melahirkan adalah 90 hari."]);
        }
        
        // --- LOGIKA ESTAFET AWAL ---
        if ($user->role === 'kabag') {
            // Kabag cuti -> Langsung lempar ke SDM
            $status = 'menunggu_sdm';
            $validatedData['approver_id'] = null;
            $target = 'SDM';
        } elseif ($user->role === 'direktur') {
            $status = 'disetujui';
            $validatedData['approver_id'] = null;
            $target = 'Sistem (Otomatis)';
        } elseif ($user->atasan_id) {
            
            // --- TAMBAHAN BARU: Cek apakah atasan langsungnya adalah SDM ---
            $atasan = User::find($user->atasan_id);
            if ($atasan && $atasan->role === 'sdm') {
                $status = 'menunggu_sdm';
                $validatedData['approver_id'] = null;
                $target = 'SDM';
            } else {
                $status = 'menunggu_atasan';
                $validatedData['approver_id'] = $user->atasan_id;
                $target = 'Atasan Langsung';
            }
            // ---------------------------------------------------------------

        } else {
            // Fallback aman
            $status = 'menunggu_sdm';
            $validatedData['approver_id'] = null;
            $target = 'SDM';
        }

        $validatedData['user_id'] = $user->id;
        $validatedData['status'] = $status; 

        $cuti = Cuti::create($validatedData);

        CutiLog::create([
            'cuti_id' => $cuti->id,
            'user_id' => $user->id,
            'status_sesudah' => 'diajukan',
            'catatan' => ucfirst($user->role) . ' mengajukan cuti'
        ]);

        $this->sendNotificationEmail($cuti);

        return redirect()->route('cuti.riwayat')->with('success', "Pengajuan cuti berhasil dikirim ke $target.");
    }
    
    public function riwayat()
    {
        $cutis = Cuti::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        $isRiwayat = true; 
        return view('cuti.index', compact('cutis', 'isRiwayat'));
    }

    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'staff') {
            return redirect()->route('cuti.riwayat');
        }

        $cutis = collect();
        $isRiwayat = false;

        if (in_array($user->role, ['super_admin', 'direktur'])) {
            $cutis = Cuti::with('user')->orderBy('created_at', 'desc')->get();
        } elseif (in_array($user->role, ['kanit', 'kasi', 'kabag'])) {
            $cutis = Cuti::with('user')->where('approver_id', $user->id)->where('status', 'menunggu_atasan')->orderBy('created_at', 'desc')->get();
        } elseif ($user->role === 'sdm') {
            $cutis = Cuti::with('user')->whereIn('status', ['menunggu_sdm', 'disetujui'])->orderBy('created_at', 'desc')->get();
        }

        // --- TAMBAHAN BARU: Ambil data user aktif dikelompokkan per Unit Kerja ---
        // --- TAMBAHAN BARU: Ambil data user aktif dikelompokkan per Atasan Langsung ---
        $bawahanByAtasan = User::select('id', 'name', 'posisi', 'atasan_id')
                            ->whereNotNull('atasan_id')
                            ->orderBy('name', 'asc')
                            ->get()
                            ->groupBy('atasan_id');

        // Ganti usersByUnit menjadi bawahanByAtasan
        return view('cuti.index', compact('cutis', 'isRiwayat', 'bawahanByAtasan'));
    }

    public function destroy($id)
    {
        $cuti = Cuti::findOrFail($id);

        if (!in_array(Auth::user()->role, ['sdm', 'super_admin'])) {
            abort(403, 'Hanya SDM atau Super Admin yang dapat menghapus cuti.');
        }

        $cuti->delete();
        return redirect()->back()->with('success', 'Data Cuti Berhasil Dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'super_admin') {
            if ($cuti->status === 'menunggu_atasan' && $cuti->approver_id !== $user->id) {
                abort(403, 'Akses ditolak. Ini bukan giliran Anda untuk menyetujui cuti ini.');
            }
        }

        $catatanLog = '';
        $isDisetujuiFinal = false; 
        $isEstafetLanjut = false;  

        // 1. KONDISI FORCE ACC SUPER ADMIN
        if ($request->action === 'force_terima' && $user->role === 'super_admin') {
            $cuti->status = 'disetujui';
            $cuti->approver_id = null; 
            $catatanLog = 'Di-FORCE ACC (Bypass) oleh Super Admin IT';
            $isDisetujuiFinal = true;

        // 2. KONDISI DITOLAK
        } elseif ($request->action === 'tolak') {
            $request->validate(['catatan_penolakan' => 'required|string']);
            $cuti->status = 'ditolak';
            $cuti->approver_id = null; 
            $cuti->catatan_penolakan = $request->catatan_penolakan;
            $catatanLog = $request->catatan_penolakan;
            
        // 3. KONDISI DITERIMA BERANTAI
        } elseif ($request->action === 'terima') {
            
            // PERBAIKAN: Set log di awal dan JANGAN ditimpa lagi di bawah
            if ($request->filled('keterangan_pengganti')) {
                $cuti->keterangan_pengganti = $request->keterangan_pengganti;
                $catatanLog = 'Disetujui oleh ' . $user->name . '. (PIC Pengganti: ' . $request->keterangan_pengganti . ')';
            } else {
                $catatanLog = 'Disetujui oleh ' . $user->name;
            }
            
            // Bersihkan catatan penolakan jika sebelumnya pernah ditolak lalu di-ACC ulang
            $cuti->catatan_penolakan = null;

            if ($cuti->status === 'menunggu_atasan') {
                
                // SKENARIO A: Kabag ACC cutinya SDM -> LANGSUNG FINAL
                if ($user->role === 'kabag' && $cuti->user->role === 'sdm') {
                    $cuti->approver_id = null;
                    $cuti->status = 'disetujui';
                    $isDisetujuiFinal = true;
                } 
                // SKENARIO B: Kasi ACC cutinya Staff/Kanit -> LOMPAT KE SDM (Bypass Kabag)
                elseif ($user->role === 'kasi') {
                    $cuti->approver_id = null;
                    $cuti->status = 'menunggu_sdm';
                    $isEstafetLanjut = true;
                }
                // SKENARIO C: Kabag ACC cutinya Kasi -> KE SDM
                elseif ($user->role === 'kabag') {
                    $cuti->approver_id = null;
                    $cuti->status = 'menunggu_sdm';
                    $isEstafetLanjut = true;
                }
                // SKENARIO D: Kanit ACC cutinya Staff -> Lanjut ke Atasannya (Kasi)
                elseif ($user->atasan_id) {
                    $atasanSelanjutnya = User::find($user->atasan_id);
                    
                    if ($atasanSelanjutnya && $atasanSelanjutnya->role === 'sdm') {
                        $cuti->approver_id = null;
                        $cuti->status = 'menunggu_sdm';
                    } else {
                        $cuti->approver_id = $user->atasan_id;
                        // Status tetap 'menunggu_atasan'
                    }
                    
                    $isEstafetLanjut = true;
                }

            } 
            // SKENARIO E: SDM ACC cutinya siapa saja (Staff/Kanit/Kasi/Kabag) -> LANGSUNG FINAL
            elseif ($user->role === 'sdm' && $cuti->status === 'menunggu_sdm') {
                $cuti->status = 'disetujui';
                $isDisetujuiFinal = true;
            }
        }

        // --- PENGURANGAN JATAH CUTI (HANYA DIEKSEKUSI JIKA SUDAH FINAL) ---
        if ($isDisetujuiFinal && strtolower($cuti->jenis_cuti) === 'tahunan') {
            $pegawai = $cuti->user; 
            $pegawai->sisa_cuti = max(0, $pegawai->sisa_cuti - $cuti->lama_cuti);
            $pegawai->save();
        }
        
        $cuti->save();

        CutiLog::create([
            'cuti_id' => $cuti->id,
            'user_id' => $user->id,
            'status_sesudah' => $cuti->status,
            'catatan' => $catatanLog
        ]);

        if ($isEstafetLanjut) {
            $this->sendNotificationEmail($cuti);
        }

        if ($isDisetujuiFinal && !empty($cuti->user->email)) {
            Mail::to($cuti->user->email)->send(new CutiDisetujuiMail($cuti));
        }

        return redirect()->back()->with('success', 'Status pengajuan cuti berhasil diperbarui');
    }
}