@extends('layouts.app')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Dokumen Pegawai: {{ $user->name }} ({{ $user->nip }})</h2>
        <a href="{{ route('user.index') }}" style="padding: 8px 12px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em;">
            &laquo; Kembali
        </a>
    </div>

    {{-- Pesan Sukses/Error --}}
    @if(session('success'))
        <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM UPLOAD DOKUMEN OLEH SDM --}}
    <div class="card" style="margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; background-color: #fdfdfd; border-radius: 8px;">
        <h4 style="margin-top: 0;">Unggah Dokumen / Sertifikat untuk Pegawai Ini</h4>
        <form action="{{ route('user.dokumen.store', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label for="tipe_dokumen">Tipe Dokumen:</label><br>
                <select name="tipe_dokumen" id="tipe_dokumen" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="" disabled selected>-- Pilih Tipe Dokumen --</option>
                    <option value="Sertifikat Pelatihan">Sertifikat Pelatihan</option>
                    <option value="Surat Keputusan (SK)">Surat Keputusan (SK)</option>
                    <option value="Surat Peringatan (SP)">Surat Peringatan (SP)</option>
                    <option value="Kontrak Kerja">Kontrak Kerja</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="file">Pilih File (PDF, JPG, PNG | Maks 2MB):</label><br>
                <input type="file" name="file" id="file" accept=".pdf,.jpg,.jpeg,.png" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <button type="submit" style="padding: 10px 15px; background-color: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                Kirim Dokumen ke Pegawai
            </button>
        </form>
    </div>

    <hr style="margin-bottom: 20px;">

    {{-- TABEL DOKUMEN --}}
    <div class="card" style="padding: 20px; border: 1px solid #ddd; background-color: white; border-radius: 8px;">
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th>No</th>
                    <th>Tipe Dokumen</th>
                    <th>Nama File</th>
                    <th>Tanggal Diunggah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($user->documents as $index => $doc)
                    <tr style="border-bottom: 1px solid #eee;">
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $doc->tipe_dokumen }}</strong></td>
                        <td>{{ $doc->file_name }}</td>
                        <td>{{ $doc->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('dokumen.show', $doc->id) }}" target="_blank" style="color: white; background-color: #2ecc71; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.9em; margin-right: 5px;">
                                Lihat
                            </a>
                            
                            {{-- Tambahan Tombol Hapus Untuk SDM --}}
                            <form action="{{ route('dokumen.destroy', $doc->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background-color: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.9em;" onclick="return confirm('Hapus dokumen ini?');">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 20px;">
                            Belum ada dokumen untuk pegawai ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection