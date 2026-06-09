@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1000px; margin: auto;">
    
    {{-- Bagian Header Aksi (Akan otomatis tersembunyi saat dicetak) --}}
    <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Detail Hasil Penilaian Kinerja</h2>
        <div>
            <button onclick="window.print()" style="padding: 8px 15px; background-color: #2ecc71; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-right: 10px;">
                🖨️ Cetak Laporan / Simpan PDF
            </button>
            @if(Auth::user()->role === 'sdm' || Auth::user()->role === 'super_admin')
                <a href="{{ route('penilaian.laporan_sdm') }}" style="padding: 8px 12px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em;">
                    &laquo; Kembali ke Laporan
                </a>
            @else
                <a href="{{ route('penilaian.bawahan') }}" style="padding: 8px 12px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em;">
                    &laquo; Kembali
                </a>
            @endif
        </div>
    </div>

    {{-- Lembar Dokumen Penilaian --}}
    <div class="print-area" style="padding: 30px; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border: 1px solid #ddd;">
        
        {{-- Kop Surat Rumah Sakit --}}
        <div style="text-align: center; margin-bottom: 25px; border-bottom: 3px double #000; padding-bottom: 10px;">
            <h3 style="margin: 0; font-size: 1.4em; letter-spacing: 1px;">RUMAH SAKIT IBU DAN ANAK (RSIA) NIRMALA KEDIRI</h3>
            <h4 style="margin: 5px 0 0 0; color: #555;">PENILAIAN KINERJA KARYAWAN</h4>
            <p style="margin: 5px 0 0 0; font-size: 0.9em; font-style: italic;">Periode Laporan: {{ $penilaian->periode_bulan }} {{ $penilaian->periode_tahun }}</p>
        </div>

        {{-- Identitas Pegawai --}}
        <table style="width: 100%; margin-bottom: 25px; font-size: 1em; line-height: 1.5;">
            <tr>
                <td style="width: 18%; font-weight: bold;">Nama Pegawai</td>
                <td style="width: 2%;">:</td>
                <td style="width: 30%;">{{ $penilaian->pegawai->name }}</td>
                <td style="width: 18%; font-weight: bold;">Atasan Penilai</td>
                <td style="width: 2%;">:</td>
                <td style="width: 30%;">{{ $penilaian->penilai->name }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">NIP</td>
                <td>:</td>
                <td>{{ $penilaian->pegawai->nip }}</td>
                <td style="font-weight: bold;">Jabatan Atasan</td>
                <td>:</td>
                <td>{{ $penilaian->penilai->posisi }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Unit Kerja</td>
                <td>:</td>
                <td>{{ $penilaian->pegawai->unit_kerja }}</td>
                <td style="font-weight: bold;">Status Karyawan</td>
                <td>:</td>
                <td>{{ ucfirst($penilaian->pegawai->status_karyawan) }}</td>
            </tr>
        </table>

        @php
            // Definisi teks indikator sesuai form asli
            $kategori_data = [
                'A' => [
                    'judul' => 'A. Perilaku - Kedisiplinan (Bobot 15%)',
                    'sub_total' => $penilaian->total_a_kedisiplinan,
                    'pertanyaan' => ['Datang tepat waktu sesuai jadwal kerja', 'Mengutamakan pelayanan / tugas selama bekerja', 'Tidak sering izin tanpa alasan jelas', 'Mengikuti aturan absensi', 'Menyelesaikan tugas tepat waktu', 'Mematuhi Peraturan yang ada di RS', 'Tidak meninggalkan tugas tanpa izin', 'Konsisten dalam kehadiran', 'Menggunakan seragam sesuai ketentuan', 'Menjaga kebersihan dan ketertiban kerja']
                ],
                'B' => [
                    'judul' => 'B. Perilaku - Kerja sama (Bobot 15%)',
                    'sub_total' => $penilaian->total_b_kerjasama,
                    'pertanyaan' => ['Mampu bekerja dalam tim', 'Saling membantu sesama rekan kerja', 'Komunikasi efektif', 'Menghargai pendapat orang lain', 'Tidak menimbulkan konflik', 'Berkontribusi dalam tim', 'Adaptif dan Informatif dengan rekan kerja', 'Bersedia menerima tugas tambahan', 'Menciptakan Hubungan kerja yang harmonis', 'Mendukung tujuan unit']
                ],
                'C' => [
                    'judul' => 'C. Perilaku - Integritas dan Loyalitas (Bobot 15%)',
                    'sub_total' => $penilaian->total_c_integritas,
                    'pertanyaan' => ['Jujur dalam bekerja', 'Menjaga kerahasiaan Rumah Sakit', 'Patuh terhadap Etika dan Peraturan Profesi', 'Tidak menyalahgunakan wewenang', 'Mampu mengendalikan emosi', 'Menjaga nama baik RS', 'Memiliki kepedulian pada lingkungan pekerjaan', 'Berperan aktif dan responsif terhadap kemajuan RS', 'Komitmen terhadap Rumah Sakit tinggi', 'Dapat dipercaya / amanah']
                ],
                'D' => [
                    'judul' => 'D. Profesionalisme - Keterampilan atau Skill (Bobot 15%)',
                    'sub_total' => $penilaian->total_d_skill,
                    'pertanyaan' => ['Kompetensi dan Kemampuan kerja', 'Ketelitian dan keakuratan kerja', 'Bekerja sesuai SOP', 'Bersikap sopan santun pada pasien dan tamu', 'Bersikap sopan santun pada rekan dan atasan', 'Mampu Menyelesaikan tugas tanpa pengawasan', 'Mampu membagi waktu kerja secara efektif', 'Kemauan belajar tinggi / tingkatkan ilmu', 'Kualitas hasil kerja baik tanpa komplain', 'Selalu menerapkan service excellent']
                ],
                'E' => [
                    'judul' => 'E. Profesionalisme - Prestasi (Bobot 15%)',
                    'sub_total' => $penilaian->total_e_prestasi,
                    'pertanyaan' => ['Mencapai target', 'Peningkatan kinerja', 'Inovasi dan kreatifitas kerja', 'Mampu menjadi teladan', 'Mendapat apresiasi', 'Hasil kerja baik', 'Kontribusi unit', 'Catatan kerja baik', 'Tidak ada pelanggaran berat', 'Konsisten performa']
                ],
                'F' => [
                    'judul' => 'F. Profesionalisme - Tanggung jawab (Bobot 15%)',
                    'sub_total' => $penilaian->total_f_tanggung_jawab,
                    'pertanyaan' => ['Tidak menunda - nunda pekerjaan', 'Menyelesaikan pekerjaan tepat waktu', 'Berani mengakui kesalahan', 'Tidak menyalahkan orang lain', 'Siap konsekuensi', 'Bertanggung jawab penggunaan fasilitas RS', 'Kepatuhan terhadap perintah atasan', 'Tidak mengabaikan tugas dari atasan', 'Tanggung jawab atas setiap pelaporan', 'Pro aktif terhadap perbaikan']
                ],
            ];
        @endphp

        {{-- Menampilkan Detail Kategori A sampai F --}}
        @foreach($kategori_data as $key => $kat)
            <div style="margin-bottom: 25px; page-break-inside: avoid;">
                <h5 style="background-color: #f4f6f7; padding: 8px; margin: 0; border: 1px solid #ddd; font-size: 1em;">{{ $kat['judul'] }}</h5>
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9em;">
                    <thead>
                        <tr style="background-color: #fafafa;">
                            <th style="border: 1px solid #ddd; padding: 6px; width: 5%; text-align: center;">No</th>
                            <th style="border: 1px solid #ddd; padding: 6px; width: 65%;">Indikator Penilaian</th>
                            <th style="border: 1px solid #ddd; padding: 6px; width: 15%; text-align: center;">Skor (1-5)</th>
                            <th style="border: 1px solid #ddd; padding: 6px; width: 15%; text-align: center;">Nilai Item</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kat['pertanyaan'] as $idx => $tanya)
                            @php
                                $skor_input = $penilaian->detail_skor[$key][$idx] ?? 0;
                                // Rumus asli: (Skor / 5) * 1.5
                                $nilai_item = ($skor_input / 5) * 1.5;
                            @endphp
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 6px; text-align: center;">{{ $idx + 1 }}</td>
                                <td style="border: 1px solid #ddd; padding: 6px;">{{ $tanya }}</td>
                                <td style="border: 1px solid #ddd; padding: 6px; text-align: center; font-weight: bold;">{{ $skor_input }}</td>
                                <td style="border: 1px solid #ddd; padding: 6px; text-align: center;">{{ number_format($nilai_item, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr style="background-color: #fdfefe; font-weight: bold;">
                            <td colspan="3" style="border: 1px solid #ddd; padding: 8px; text-align: right;">Total Nilai Sub Kategori:</td>
                            <td style="border: 1px solid #ddd; padding: 8px; text-align: center; color: #2c3e50; font-size: 1.05em;">{{ number_format($kat['sub_total'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endforeach

        {{-- Menampilkan Detail Kategori G (KPI Unit) --}}
        <div style="margin-bottom: 25px; page-break-inside: avoid;">
            <h5 style="background-color: #eaf2f8; padding: 8px; margin: 0; border: 1px solid #ddd; font-size: 1em;">G. KPI / MUTU UNIT (* Diisi sesuai Mutu Unit Masing-Masing)</h5>
            <table style="width: 100%; border-collapse: collapse; font-size: 0.9em;">
                <thead>
                    <tr style="background-color: #fafafa;">
                        <th style="border: 1px solid #ddd; padding: 6px; width: 10%; text-align: center;">No</th>
                        <th style="border: 1px solid #ddd; padding: 6px; width: 75%;">Indikator Mutu Unit</th>
                        <th style="border: 1px solid #ddd; padding: 6px; width: 15%; text-align: center;">Capaian (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i = 0; $i < 10; $i++)
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 6px; text-align: center;">{{ $i + 1 }}</td>
                            <td style="border: 1px solid #ddd; padding: 6px; color: #7f8c8d;">Indikator Kinerja Mutu ke-{{ $i + 1 }}</td>
                            <td style="border: 1px solid #ddd; padding: 6px; text-align: center; font-weight: bold;">{{ $penilaian->detail_skor['G'][$i] ?? 0 }}%</td>
                        </tr>
                    @endfor
                    <tr style="background-color: #fdfefe; font-weight: bold;">
                        <td colspan="2" style="border: 1px solid #ddd; padding: 8px; text-align: right;">Total Nilai Sub KPI Unit (Bobot Terfaktor):</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; color: #2c3e50;">{{ number_format($penilaian->total_g_kpi_unit, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- REKAPITULASI TOTAL KESELURUHAN --}}
        <div style="margin-bottom: 25px; page-break-inside: avoid;">
            <h4 style="border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 10px;">TOTAL NILAI KESELURUHAN</h4>
            <table style="width: 100%; border-collapse: collapse; font-size: 1em;">
                <tr style="background-color: #f8f9fa; font-weight: bold; border: 1px solid #ddd;">
                    <td style="padding: 12px; width: 70%; border: 1px solid #ddd;">TOTAL NILAI SKOR AKHIR KINERJA</td>
                    <td style="padding: 12px; width: 30%; text-align: center; font-size: 1.3em; color: #2c3e50; border: 1px solid #ddd;">{{ $penilaian->total_keseluruhan }}</td>
                </tr>
                <tr style="background-color: #fff; font-weight: bold; border: 1px solid #ddd;">
                    <td style="padding: 12px; border: 1px solid #ddd;">PREDIKAT / GRADE KARYAWAN</td>
                    <td style="padding: 12px; text-align: center; font-size: 1.2em; color: #27ae60; border: 1px solid #ddd;">{{ $penilaian->grade_huruf }}</td>
                </tr>
            </table>
        </div>

        {{-- Catatan Kualitatif Penilaian --}}
        <div style="margin-bottom: 35px; page-break-inside: avoid;">
            <h4 style="border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 10px;">CATATAN EVALUASI & TINDAK LANJUT</h4>
            <div style="margin-bottom: 10px;">
                <strong>1. Kelebihan Karyawan:</strong>
                <p style="margin: 5px 0 15px 0; padding: 10px; background-color: #fafafa; border: 1px solid #eee; min-height: 40px;">{{ $penilaian->kelebihan_pegawai ?? '-' }}</p>
            </div>
            <div style="margin-bottom: 10px;">
                <strong>2. Aspek Yang Perlu Ditingkatkan:</strong>
                <p style="margin: 5px 0 15px 0; padding: 10px; background-color: #fafafa; border: 1px solid #eee; min-height: 40px;">{{ $penilaian->aspek_peningkatan ?? '-' }}</p>
            </div>
            <div style="margin-bottom: 10px;">
                <strong>3. Rekomendasi / Tindak Lanjut Atasan:</strong>
                <p style="margin: 5px 0 0 0; padding: 10px; background-color: #fafafa; border: 1px solid #eee; min-height: 40px;">{{ $penilaian->rekomendasi_tindak_lanjut ?? '-' }}</p>
            </div>
        </div>

        {{-- Bagian Tanda Tangan Pengesahan Bertingkat --}}
        <div style="margin-top: 50px; page-break-inside: avoid;">
            <table style="width: 100%; text-align: center; font-size: 0.95em;">
                <tr>
                    <td style="width: 33%;">Mengesahkan,</td>
                    <td style="width: 33%;">Mengetahui,</td>
                    <td style="width: 33%;">Kediri, {{ $penilaian->created_at->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding-bottom: 60px;">RSIA Nirmala Kediri</td>
                    <td style="font-weight: bold; padding-bottom: 60px;">Atasan Penilai</td>
                    <td style="font-weight: bold; padding-bottom: 60px;">Penilai</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; text-decoration: underline;">( Direktur )</td>
                    <td style="font-weight: bold; text-decoration: underline;">( KASI / Supervisor )</td>
                    <td style="font-weight: bold; text-decoration: underline;">( {{ $penilaian->penilai->name }} )</td>
                </tr>
            </table>
        </div>

    </div>
</div>

{{-- CSS Tambahan Khusus Cetak (Print Stylesheet) --}}
<style>
@media print {
    body {
        background-color: #fff;
        color: #000;
    }
    .no-print {
        display: none !important; /* Sembunyikan tombol navigasi saat cetak */
    }
    .print-area {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
}
</style>
@endsection