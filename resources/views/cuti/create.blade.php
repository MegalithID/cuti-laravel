@extends('layouts.app')

@section('title', 'Pengajuan Cuti')

@section('content')

<div class="card" style="max-width: 800px; margin: 0 auto;">

    <h2 style="margin-bottom: 20px; color:#2c3e50;">Form Pengajuan Cuti</h2>

    <a href="{{ route('cuti.riwayat') }}" 
       style="display:inline-block; margin-bottom:15px; color:#3498db; text-decoration: none;">
        ← Kembali ke Riwayat Cuti
    </a>

    <div style="background-color: #e8f4fd; border-left: 4px solid #3498db; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
        <h4 style="margin: 0; color: #2c3e50;">Informasi Cuti</h4>
        <p style="margin: 5px 0 0 0; color: #34495e;">
            Sisa Cuti Tahunan Anda saat ini: 
            <strong style="font-size: 1.2em; color: #e74c3c;">{{ Auth::user()->sisa_cuti ?? 0 }} Hari</strong>
        </p>
        <small style="color: #7f8c8d;">*Cuti alasan penting (Melahirkan/Menikah) tidak memotong jatah ini.</small>
    </div>

    @if ($errors->any())
        <div class="alert-error" style="background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:15px;">
            <ul style="margin-left:15px; margin-bottom:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cuti.store') }}" method="POST">
        @csrf

        <p style="margin-bottom:15px;">Yang bertanda tangan dibawah ini:</p>

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold;">Nama:</label>
            <input type="text" value="{{ Auth::user()->name }}" readonly
                style="width:100%; padding:10px; background:#ecf0f1; border:1px solid #ccc; border-radius:6px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold;">Unit Kerja:</label>
            <input type="text" value="{{ Auth::user()->unit_kerja }}" readonly
                style="width:100%; padding:10px; background:#ecf0f1; border:1px solid #ccc; border-radius:6px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold;">Alamat Selama Cuti:</label>
            <input type="text" name="alamat_selama_cuti" value="{{ old('alamat_selama_cuti') }}" required
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; box-sizing: border-box;">
        </div>

        <hr style="margin:20px 0; border: 0; border-top: 1px solid #eee;">

        <p style="margin-bottom:15px;">Dengan ini saya mengajukan cuti:</p>

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold; display:block; margin-bottom:5px;">Jenis Cuti:</label>
            <select name="jenis_cuti" id="jenis_cuti"
                style="width:100%; max-width:300px; padding:10px; border-radius:6px; border:1px solid #ccc;" required>
                <option value="">-- Pilih Jenis Cuti --</option>
                <option value="tahunan" {{ old('jenis_cuti') == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                <option value="menikah" {{ old('jenis_cuti') == 'menikah' ? 'selected' : '' }}>Menikah</option>
                <option value="melahirkan" {{ old('jenis_cuti') == 'melahirkan' ? 'selected' : '' }}>Melahirkan</option>
            </select>
        </div>

        <div style="margin-bottom:15px; display:flex; gap:10px; align-items:center;">
            <div>
                <label style="font-weight:bold; display:block; margin-bottom:5px;">Lama Cuti:</label>
                <input type="number" name="lama_cuti" id="lama_cuti"
                    style="width:80px; padding:10px; border-radius:6px; border:1px solid #ccc;"
                    value="{{ old('lama_cuti') }}" required min="1">
            </div>
            <div style="margin-top:25px;">
                <select name="satuan_waktu" id="satuan_waktu"
                    style="padding:10px; border-radius:6px; border:1px solid #ccc;">
                    <option value="hari" {{ old('satuan_waktu') == 'hari' ? 'selected' : '' }}>Hari</option>
                    <option value="bulan" {{ old('satuan_waktu') == 'bulan' ? 'selected' : '' }}>Bulan</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom:20px;">
            <label style="font-weight:bold; display:block; margin-bottom:5px;">Tanggal Cuti:</label>
            <div style="display:flex; gap:10px; align-items:center;">
                <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                    value="{{ old('tanggal_mulai') }}"
                    style="padding:10px; border-radius:6px; border:1px solid #ccc;" required>

                <span style="font-weight:bold; color:#7f8c8d;">s/d</span>

                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                    value="{{ old('tanggal_selesai') }}"
                    style="padding:10px; border-radius:6px; border:1px solid #ccc;" required>
            </div>
        </div>

        <p style="margin-bottom:25px; color:#7f8c8d; font-style:italic;">
            Demikian surat ini saya buat. Atas perhatian dan perkenannya saya ucapkan terima kasih.
        </p>

        <button type="submit"
            style="background:#3498db; color:white; padding:12px 25px; border:none; border-radius:6px; font-size:16px; font-weight:bold; cursor:pointer; width:100%;">
            Kirim Pengajuan Cuti
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisCutiDropdown = document.getElementById('jenis_cuti');
    const inputLamaCuti = document.getElementById('lama_cuti');
    const dropdownSatuan = document.getElementById('satuan_waktu');
    const tglMulai = document.getElementById('tanggal_mulai');
    const tglSelesai = document.getElementById('tanggal_selesai');

    // 1. Fungsi Hitung Otomatis Lama Cuti jika Tanggal diubah
    function hitungLamaCutiDariTanggal() {
        if (tglMulai.value && tglSelesai.value && dropdownSatuan.value === 'hari') {
            const start = new Date(tglMulai.value);
            const end = new Date(tglSelesai.value);

            if (end >= start) {
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // +1 karena hari H dihitung libur
                inputLamaCuti.value = diffDays;
            } else {
                // Jika tanggal selesai lebih kecil dari tanggal mulai
                tglSelesai.value = tglMulai.value;
                inputLamaCuti.value = 1;
            }
        }
    }

    // 2. Fungsi Hitung Otomatis Tanggal Selesai jika Lama Cuti diubah
    function hitungTanggalSelesaiDariLama() {
        if (tglMulai.value && inputLamaCuti.value && dropdownSatuan.value === 'hari') {
            const start = new Date(tglMulai.value);
            const lama = parseInt(inputLamaCuti.value, 10);

            if (lama > 0) {
                // Tambahkan hari (Lama - 1)
                start.setDate(start.getDate() + (lama - 1));

                // Format ke YYYY-MM-DD
                const year = start.getFullYear();
                const month = String(start.getMonth() + 1).padStart(2, '0');
                const day = String(start.getDate()).padStart(2, '0');

                tglSelesai.value = `${year}-${month}-${day}`;
            }
        }
    }

    // 3. Event Listener untuk Jenis Cuti (Otomatis set nilai)
    jenisCutiDropdown.addEventListener('change', function() {
        let jenis = this.value.toLowerCase();
        
        if (jenis === 'menikah') {
            inputLamaCuti.value = 3;
            dropdownSatuan.value = 'hari';
            inputLamaCuti.setAttribute('readonly', true); // Kunci agar tidak diubah manual
            inputLamaCuti.style.backgroundColor = '#ecf0f1';
        } else if (jenis === 'melahirkan') {
            inputLamaCuti.value = 90;
            dropdownSatuan.value = 'hari';
            inputLamaCuti.setAttribute('readonly', true); // Kunci
            inputLamaCuti.style.backgroundColor = '#ecf0f1';
        } else {
            // Jika Tahunan atau kosong
            inputLamaCuti.value = '';
            inputLamaCuti.removeAttribute('readonly'); // Buka kunci
            inputLamaCuti.style.backgroundColor = 'white';
        }

        // Jika sudah ada tanggal mulai, langsung hitung tanggal selesainya
        if (tglMulai.value) {
            hitungTanggalSelesaiDariLama();
        }
    });

    // 4. Event Listener untuk Tanggal dan Input
    tglMulai.addEventListener('change', function() {
        if (inputLamaCuti.value) {
            hitungTanggalSelesaiDariLama();
        } else if (tglSelesai.value) {
            hitungLamaCutiDariTanggal();
        }
    });

    tglSelesai.addEventListener('change', function() {
        // Hanya izinkan hitung mundur jika jenis cuti bukan menikah/melahirkan
        if (jenisCutiDropdown.value !== 'menikah' && jenisCutiDropdown.value !== 'melahirkan') {
            hitungLamaCutiDariTanggal();
        } else {
            // Paksa kembalikan ke tanggal yang benar sesuai jatah
            hitungTanggalSelesaiDariLama();
            alert('Tanggal selesai untuk cuti khusus sudah ditetapkan otomatis oleh sistem.');
        }
    });

    inputLamaCuti.addEventListener('input', hitungTanggalSelesaiDariLama);
    dropdownSatuan.addEventListener('change', hitungTanggalSelesaiDariLama);
});
</script>

@endsection