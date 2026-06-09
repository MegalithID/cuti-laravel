@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1000px; margin: auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Form Penilaian Kinerja</h2>
        <a href="{{ route('penilaian.bawahan') }}" style="padding: 8px 12px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 4px;">&laquo; Kembali</a>
    </div>

    <div class="card" style="padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 20px; padding: 15px; background-color: #f8f9fa; border-left: 4px solid #3498db;">
            <strong>Nama Pegawai:</strong> {{ $pegawai->name }} <br>
            <strong>NIP:</strong> {{ $pegawai->nip }} <br>
            <strong>Unit Kerja:</strong> {{ $pegawai->unit_kerja }}
        </div>

        <form action="{{ route('penilaian.store', $pegawai->id) }}" method="POST">
            @csrf

            {{-- Pemilihan Periode --}}
            <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                <div style="flex: 1;">
                    <label>Periode Bulan:</label>
                    <select name="periode_bulan" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                            <option value="{{ $bulan }}">{{ $bulan }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex: 1;">
                    <label>Periode Tahun:</label>
                    <input type="number" name="periode_tahun" value="{{ date('Y') }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
            </div>

            @php
                // Data Indikator diekstrak dari dokumen PDF RSIA Nirmala
                $kategori_penilaian = [
                    'skor_a' => [
                        'judul' => 'A. Perilaku - Kedisiplinan (Bobot 15%)',
                        'pertanyaan' => ['Datang tepat waktu sesuai jadwal kerja', 'Mengutamakan pelayanan / tugas selama bekerja', 'Tidak sering izin tanpa alasan jelas', 'Mengikuti aturan absensi', 'Menyelesaikan tugas tepat waktu', 'Mematuhi Peraturan yang ada di RS', 'Tidak meninggalkan tugas tanpa izin', 'Konsisten dalam kehadiran', 'Menggunakan seragam sesuai ketentuan', 'Menjaga kebersihan dan ketertiban kerja']
                    ],
                    'skor_b' => [
                        'judul' => 'B. Perilaku - Kerja sama (Bobot 15%)',
                        'pertanyaan' => ['Mampu bekerja dalam tim', 'Saling membantu sesama rekan kerja', 'Komunikasi efektif', 'Menghargai pendapat orang lain', 'Tidak menimbulkan konflik', 'Berkontribusi dalam tim', 'Adaptif dan Informatif dengan rekan kerja', 'Bersedia menerima tugas tambahan', 'Menciptakan Hubungan kerja yang harmonis', 'Mendukung tujuan unit']
                    ],
                    'skor_c' => [
                        'judul' => 'C. Perilaku - Integritas dan Loyalitas (Bobot 15%)',
                        'pertanyaan' => ['Jujur dalam bekerja', 'Menjaga kerahasiaan Rumah Sakit', 'Patuh terhadap Etika dan Peraturan Profesi', 'Tidak menyalahgunakan wewenang', 'Mampu mengendalikan emosi', 'Menjaga nama baik RS', 'Memiliki kepedulian pada lingkungan pekerjaan', 'Berperan aktif dan responsif terhadap kemajuan RS', 'Komitmen terhadap Rumah Sakit tinggi', 'Dapat dipercaya / amanah']
                    ],
                    'skor_d' => [
                        'judul' => 'D. Profesionalisme - Keterampilan atau Skill (Bobot 15%)',
                        'pertanyaan' => ['Kompetensi dan Kemampuan kerja', 'Ketelitian dan keakuratan kerja', 'Bekerja sesuai SOP', 'Bersikap sopan santun pada pasien dan tamu', 'Bersikap sopan santun pada rekan dan atasan', 'Mampu Menyelesaikan tugas tanpa pengawasan', 'Mampu membagi waktu kerja secara efektif', 'Kemauan belajar tinggi / tingkatkan ilmu', 'Kualitas hasil kerja baik tanpa komplain', 'Selalu menerapkan service excellent']
                    ],
                    'skor_e' => [
                        'judul' => 'E. Profesionalisme - Prestasi (Bobot 15%)',
                        'pertanyaan' => ['Mencapai target', 'Peningkatan kinerja', 'Inovasi dan kreatifitas kerja', 'Mampu menjadi teladan', 'Mendapat apresiasi', 'Hasil kerja baik', 'Kontribusi unit', 'Catatan kerja baik', 'Tidak ada pelanggaran berat', 'Konsisten performa']
                    ],
                    'skor_f' => [
                        'judul' => 'F. Profesionalisme - Tanggung jawab (Bobot 15%)',
                        'pertanyaan' => ['Tidak menunda - nunda pekerjaan', 'Menyelesaikan pekerjaan tepat waktu', 'Berani mengakui kesalahan', 'Tidak menyalahkan orang lain', 'Siap konsekuensi', 'Bertanggung jawab penggunaan fasilitas RS', 'Kepatuhan terhadap perintah atasan', 'Tidak mengabaikan tugas dari atasan', 'Tanggung jawab atas setiap pelaporan', 'Pro aktif terhadap perbaikan']
                    ],
                ];
            @endphp

            {{-- Looping Kategori A sampai F --}}
            @foreach($kategori_penilaian as $kode => $kategori)
                <div style="margin-bottom: 30px;">
                    <h4 style="background-color: #2c3e50; color: white; padding: 10px; margin-bottom: 0;">{{ $kategori['judul'] }}</h4>
                    <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                        <thead style="background-color: #f2f2f2;">
                            <tr>
                                <th style="padding: 10px; border: 1px solid #ddd; width: 5%;">No</th>
                                <th style="padding: 10px; border: 1px solid #ddd; width: 55%;">Indikator Penilaian</th>
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Skor (1 - 5)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategori['pertanyaan'] as $index => $tanya)
                                <tr>
                                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $index + 1 }}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">{{ $tanya }}</td>
                                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                        <div style="display: flex; justify-content: center; gap: 15px;">
                                            @for($i = 1; $i <= 5; $i++)
                                                <label style="cursor: pointer;">
                                                    <input type="radio" name="{{ $kode }}[{{ $index }}]" value="{{ $i }}" required> {{ $i }}
                                                </label>
                                            @endfor
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach

            {{-- Kategori G: KPI Mutu Unit --}}
            <div style="margin-bottom: 30px;">
                <h4 style="background-color: #27ae60; color: white; padding: 10px; margin-bottom: 0;">G. KPI / Mutu Unit</h4>
                <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                    <thead style="background-color: #f2f2f2;">
                        <tr>
                            <th style="padding: 10px; border: 1px solid #ddd; width: 5%;">No</th>
                            <th style="padding: 10px; border: 1px solid #ddd;">Target Capaian Individu (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < 10; $i++)
                            <tr>
                                <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $i + 1 }}</td>
                                <td style="padding: 10px; border: 1px solid #ddd;">
                                    <input type="number" name="skor_g[{{ $i }}]" min="0" max="100" placeholder="Masukkan angka 0 - 100" required style="width: 100%; padding: 5px;">
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            {{-- Catatan Penilaian --}}
            <div style="margin-bottom: 30px;">
                <h4 style="border-bottom: 2px solid #2c3e50; padding-bottom: 5px;">Catatan Penilaian Akhir</h4>
                
                <label style="font-weight: bold;">1. Kelebihan Pegawai:</label>
                <textarea name="kelebihan_pegawai" rows="3" style="width: 100%; padding: 8px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc;"></textarea>

                <label style="font-weight: bold;">2. Aspek yang perlu ditingkatkan:</label>
                <textarea name="aspek_peningkatan" rows="3" style="width: 100%; padding: 8px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc;"></textarea>

                <label style="font-weight: bold;">3. Rekomendasi / Tindak Lanjut:</label>
                <textarea name="rekomendasi_tindak_lanjut" rows="3" style="width: 100%; padding: 8px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc;"></textarea>
            </div>

            <button type="submit" style="width: 100%; padding: 15px; background-color: #3498db; color: white; border: none; font-size: 1.1em; font-weight: bold; border-radius: 4px; cursor: pointer;">
                Simpan Penilaian Kinerja
            </button>
        </form>
    </div>
</div>
@endsection