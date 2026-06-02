@extends('layouts.app') 

@section('content')
<div class="container">
    <h2>Manajemen Dokumen Kepegawaian</h2>

    {{-- 1. Pesan Sukses & Error Validasi --}}
    @if(session('success'))
        <div class="alert alert-success" style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 2. Form Upload Dokumen --}}
    <div class="card" style="margin-bottom: 30px; padding: 20px; border: 1px solid #ddd;">
        <h4>Unggah Dokumen Baru</h4>
        {{-- PENTING: Wajib gunakan enctype="multipart/form-data" untuk upload file --}}
        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label for="tipe_dokumen">Tipe Dokumen:</label><br>
                <select name="tipe_dokumen" id="tipe_dokumen" required style="width: 100%; padding: 8px;">
                    <option value="" disabled selected>-- Pilih Tipe Dokumen --</option>
                    <option value="KTP">KTP</option>
                    <option value="Kartu Keluarga">Kartu Keluarga</option>
                    <option value="Ijazah">Ijazah</option>
                    <option value="Transkrip Nilai">Transkrip Nilai</option>
                    <option value="STR">Surat Tanda Registrasi (STR)</option>
                    <option value="Sertifikat">Sertifikat Pelatihan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="file">Pilih File (PDF, JPG, PNG | Maks 2MB):</label><br>
                <input type="file" name="file" id="file" accept=".pdf,.jpg,.jpeg,.png" required style="width: 100%; padding: 8px;">
            </div>

            <button type="submit" style="padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">
                Unggah Dokumen
            </button>
        </form>
    </div>

    <hr>

    {{-- 3. Tabel Daftar Dokumen --}}
    <h4>Daftar Dokumen Saya</h4>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: left;">
        <thead>
            <tr>
                <th>No</th>
                <th>Tipe Dokumen</th>
                <th>Nama File</th>
                <th>Tanggal Diunggah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokumen as $index => $doc)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $doc->tipe_dokumen }}</strong></td>
                    <td>{{ $doc->file_name }}</td>
                    <td>{{ $doc->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        {{-- Tombol Lihat/Unduh --}}
                        <a href="{{ route('dokumen.show', $doc->id) }}" target="_blank" style="color: blue; text-decoration: none; margin-right: 10px;">
                            Lihat / Unduh
                        </a>

                        {{-- Tombol Hapus (Menggunakan Form karena method DELETE) --}}
                        <form action="{{ route('dokumen.destroy', $doc->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: red; background: none; border: none; padding: 0; cursor: pointer; text-decoration: underline;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada dokumen yang diunggah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection