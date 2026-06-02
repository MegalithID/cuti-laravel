<?php

namespace App\Http\Controllers;

use App\Models\DokumenPegawai;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Mail\DokumenBaruMail;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $userLogin = Auth::user();
        $query = User::query();

        // 1. Filter Role (SDM tidak melihat Super Admin)
        if ($userLogin->role === 'sdm') {
            $query->where('role', '!=', 'super_admin');
        }

        // 2. Fitur Pencarian berdasarkan Nama atau NIP
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('unit_kerja', 'like', "%{$search}%");
            });
        }


        // 3. Filter Pengajuan Cuti
        if (in_array($userLogin->role, ['sdm', 'super_admin']) && $request->filled('filter')) {
            if ($request->filter === 'mengajukan_cuti') {
                $query->whereHas('cuti', function($q) {
                    $q->whereIn('status', [
                        'menunggu_kabag', 
                        'menunggu_sdm', 
                        'disetujui',
                        'ditolak',
                        'menunggu_direktur'
                    ]);
                });
            }
        }

        // 4. Ubah get() menjadi paginate(10)
        // ->appends() berfungsi agar query pencarian & filter tidak hilang saat menekan tombol "Next"
        $users = $query->orderBy('name', 'asc')->paginate(10)->appends($request->query());
        
        $hariIni = Carbon::now();
        $batasPeringatan = Carbon::now()->addDays(30);

        // Bagian kontrak tetap menggunakan get() karena biasanya hanya untuk alert/notifikasi
        $kontrakHampirHabis = User::where('status_karyawan', 'kontrak')
                                    ->whereNotNull('tanggal_selesai_kontrak')
                                    ->whereBetween('tanggal_selesai_kontrak', [$hariIni, $batasPeringatan])
                                    ->get();

        $kontrakHabis = User::where('status_karyawan', 'kontrak')
                            ->whereNotNull('tanggal_selesai_kontrak')
                            ->where('tanggal_selesai_kontrak', '<', $hariIni)
                            ->get();
                            
        return view('user.index', compact('users', 'kontrakHampirHabis', 'kontrakHabis'));
    }

    public function create()
    {
        $daftarPosisi = User::whereNotNull('posisi')
            ->select('unit_kerja', 'posisi')
            ->distinct()
            ->get()
            ->groupBy('unit_kerja')
            ->map(function($item){
                return $item->pluck('posisi');
            });
            
            $daftarAtasan = User::whereIn('role', ['kanit', 'kasi', 'kabag', 'sdm', 'direktur']) // <-- Tambahkan 'sdm' di sini
            ->select('id', 'name', 'role', 'unit_kerja') 
            ->orderBy('name', 'asc')
            ->get();

        return view('user.create', compact('daftarPosisi', 'daftarAtasan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nip' => 'required|string|unique:users,nip',
            'password' => 'required|min:6',
            'role' => 'required|in:staff,kanit,kasi,kabag,sdm,direktur,super_admin',
            'unit_kerja' => 'required|string|max:255',
            'posisi' => 'nullable|string|max:255',
            'posisi_baru' => 'nullable|string|max:255',
            'atasan_id' => 'nullable|exists:users,id',
            'status_karyawan' => 'required|in:tetap,kontrak',
            'tanggal_mulai_kontrak' => 'nullable|required_if:status_karyawan,kontrak|date',
            'tanggal_selesai_kontrak' => 'nullable|required_if:status_karyawan,kontrak|date|after_or_equal:tanggal_mulai_kontrak',
        ]);

        
        if ($request->role === 'super_admin' && Auth::user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses ditolak! Hanya Super Admin yang dapat membuat akun Super Admin baru.');
        }

        $posisiFinal = ($request->posisi === 'TAMBAH_BARU') ? $request->posisi_baru : $request->posisi;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'unit_kerja' => $request->unit_kerja,
            'posisi' => $posisiFinal,
            'atasan_id' => $request->atasan_id,
            'status_karyawan' => $request->status_karyawan,
            'tanggal_mulai_kontrak' => $request->tanggal_mulai_kontrak,
            'tanggal_selesai_kontrak' => $request->tanggal_selesai_kontrak,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        
        if ($user->role === 'super_admin' && Auth::user()->role !== 'super_admin') {
            return redirect()->route('user.index')->with('error', 'Akses ditolak! Anda tidak memiliki wewenang untuk mengedit akun Super Admin.');
        }

        $daftarPosisi = User::whereNotNull('posisi')
            ->select('unit_kerja', 'posisi')
            ->distinct()
            ->get()
            ->groupBy('unit_kerja')
            ->map(function($item){
                return $item->pluck('posisi');
            });
            
            $daftarAtasan = User::whereIn('role', ['kanit', 'kasi', 'kabag', 'sdm', 'direktur']) // <-- Tambahkan 'sdm' di sini
            ->select('id', 'name', 'role', 'unit_kerja') 
            ->orderBy('name', 'asc')
            ->get();

        return view('user.edit', compact('user', 'daftarPosisi', 'daftarAtasan'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'nip' => 'required|string|unique:users,nip,' . $id,
            'password' => 'nullable|min:6',
            // Tambahkan super_admin ke daftar validasi
            'role' => 'required|in:staff,kanit,kasi,kabag,sdm,direktur,super_admin',
            'unit_kerja' => 'required|string|max:255',
            'posisi' => 'nullable|string|max:255',
            'posisi_baru' => 'nullable|string|max:255',
            'atasan_id' => 'nullable|exists:users,id|not_in:' . $id,
            'status_karyawan' => 'required|in:tetap,kontrak',
            'tanggal_mulai_kontrak' => 'nullable|required_if:status_karyawan,kontrak|date',
            'tanggal_selesai_kontrak' => 'nullable|required_if:status_karyawan,kontrak|date|after_or_equal:tanggal_mulai_kontrak',
        ]);

        // 5. Keamanan Update: Cegah SDM mengubah role pegawai biasa menjadi Super Admin
        if ($request->role === 'super_admin' && Auth::user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses ditolak! Anda tidak dapat memberikan role Super Admin.');
        }

        $posisiFinal = ($request->posisi === 'TAMBAH_BARU') ? $request->posisi_baru : $request->posisi;

        $user->fill([
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'role' => $request->role,
            'unit_kerja' => $request->unit_kerja,
            'posisi' => $posisiFinal,
            'atasan_id' => $request->atasan_id,
            'status_karyawan' => $request->status_karyawan,
            'tanggal_mulai_kontrak' => $request->tanggal_mulai_kontrak,
            'tanggal_selesai_kontrak' => $request->tanggal_selesai_kontrak,
        ]);

        if ($request->filled('password')){
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Cek apakah ada request redirect_to (URL halaman sebelumnya)
        $redirectUrl = $request->input('redirect_to', route('user.index'));
    
        return redirect($redirectUrl)->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus diri sendiri.');
        }

        // 6. Keamanan Destroy: Cegah SDM menghapus akun Super Admin
        if ($user->role === 'super_admin' && Auth::user()->role !== 'super_admin') {
            return back()->with('error', 'Akses ditolak! Anda tidak bisa menghapus akun Super Admin.');
        }

        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }

    public function lihatDokumen($id)
    {
       
        $user = User::with('documents')->findOrFail($id);
        
        return view('user.dokumen', compact('user'));
    }

    public function resetCuti(Request $request, $id)
    {
        // Proteksi tingkat dewa: HANYA Super Admin yang boleh akses URL ini
        if (Auth::user()->role !== 'super_admin') {
            return back()->with('error', 'Akses Ditolak! Hanya Super Admin yang dapat merubah jatah cuti secara manual.');
        }

        $request->validate([
            'sisa_cuti' => 'required|integer|min:0'
        ]);

        $user = User::findOrFail($id);
        $user->sisa_cuti = $request->sisa_cuti;
        $user->save();

        return redirect()->route('user.index')->with('success', "Jatah cuti milik {$user->name} berhasil diubah menjadi {$user->sisa_cuti} hari.");
    }

    public function resetAllCuti(Request $request)
{
    // Validasi Role: Hanya SDM dan Super Admin
    if (!in_array(Auth::user()->role, ['sdm', 'super_admin'])) {
        return back()->with('error', 'Anda tidak memiliki wewenang untuk melakukan reset masal.');
    }

    $request->validate([
        'jumlah_reset' => 'required|integer|min:0'
    ]);

    // Update seluruh user sekaligus (kecuali mungkin super_admin sendiri jika mau)
    $jumlah = User::query()->update(['sisa_cuti' => $request->jumlah_reset]);

    return redirect()->route('user.index')->with('success', "Berhasil! Jatah cuti tahunan untuk {$jumlah} pegawai telah direset menjadi {$request->jumlah_reset} hari.");
}

public function storeDokumen(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'tipe_dokumen' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', 
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileNameToStore = time() . '_' . $user->id . '_' . $originalName;

        // Simpan file ke storage
        $path = $file->storeAs($user->id, $fileNameToStore, 'dokumen_rahasia');

        // Simpan ke database
        $dokumen = DokumenPegawai::create([
            'user_id'      => $user->id,
            'tipe_dokumen' => $request->tipe_dokumen,
            'file_name'    => $originalName,
            'file_path'    => $path,
        ]);

        // 👇 TAMBAHKAN KODE EMAIL DI SINI 👇
        try {
            // Mengirim email beserta lampirannya
            Mail::to($user->email)->send(new DokumenBaruMail($user, $dokumen, $path));
        } catch (\Exception $e) {
            // Jika email gagal terkirim (misal internet putus / SMTP salah), 
            // file tetap tersimpan di aplikasi, tapi kita beri pesan peringatan
            return redirect()->back()->with('success', 'Dokumen tersimpan di sistem, TETAPI gagal dikirim ke email pegawai: ' . $e->getMessage());
        }
 

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah dan dikirim ke email ' . $user->name);
    }
}
