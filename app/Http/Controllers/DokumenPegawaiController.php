<?php

namespace App\Http\Controllers;

use App\Models\DokumenPegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class DokumenPegawaiController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Sekarang Intelephense akan mengenali method documents()
        $dokumen = $user->documents()->latest()->get();
        
        return view('dokumen.index', compact('dokumen'));
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'tipe_dokumen' => 'required|string|max:255',
            // Maksimal 2MB, format PDF, JPG, JPEG, PNG
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', 
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        

        $fileNameToStore = time() . '_' . Auth::id() . '_' . $originalName;


        $path = $file->storeAs(Auth::id(), $fileNameToStore, 'dokumen_rahasia');


        DokumenPegawai::create([
            'user_id'      => Auth::id(),
            'tipe_dokumen' => $request->tipe_dokumen,
            'file_name'    => $originalName,
            'file_path'    => $path,
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah!');
    }

    public function show($id)
    {
        $dokumen = DokumenPegawai::findOrFail($id);

        // PROTEKSI: Pastikan yang mengakses adalah pemilik dokumen atau Admin/HRD
        if (Auth::id() !== $dokumen->user_id && !in_array(Auth::user()->role, ['admin', 'sdm'])) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        // Cek apakah file fisiknya ada di storage (sesuaikan dengan nama disk yang kamu buat)
        if (!Storage::disk('dokumen_rahasia')->exists($dokumen->file_path)) {
            abort(404, 'File tidak ditemukan di server.');
        }

    
        return Storage::disk('dokumen_rahasia')->response($dokumen->file_path);
    }

    public function destroy($id)
    {
        $dokumen = DokumenPegawai::findOrFail($id);

        if (Auth::id() !== $dokumen->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk menghapus dokumen ini.');
        }

        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
