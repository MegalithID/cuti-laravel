@extends('layouts.app')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Laporan Penilaian Kinerja</h2>
        <a href="{{ route('user.index') }}" style="padding: 8px 12px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em;">
            &laquo; Kembali ke Data Pegawai
        </a>
    </div>

    <div class="card" style="padding: 20px; border-radius: 8px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 900px;">
            <thead style="background-color: #f8f9fa; text-align: left;">
                <tr>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">No</th>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Periode</th>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Nama Pegawai (Dinilai)</th>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Penilai (Atasan)</th>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: center;">Skor Akhir</th>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: center;">Grade</th>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penilaians as $index => $penilaian)
                    @php
                        // Pewarnaan Label Berdasarkan Grade
                        $badgeColor = '#95a5a6'; // default abu-abu
                        if ($penilaian->grade_huruf === 'Sangat Baik') {
                            $badgeColor = '#2ecc71'; // Hijau
                        } elseif ($penilaian->grade_huruf === 'Baik') {
                            $badgeColor = '#3498db'; // Biru
                        } elseif ($penilaian->grade_huruf === 'Sedang') {
                            $badgeColor = '#f1c40f'; // Kuning (text sedikit gelap agar terbaca)
                        } elseif ($penilaian->grade_huruf === 'Kurang') {
                            $badgeColor = '#e67e22'; // Oranye
                        } elseif ($penilaian->grade_huruf === 'Sangat Kurang') {
                            $badgeColor = '#e74c3c'; // Merah
                        }
                    @endphp
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px;">{{ $index + 1 }}</td>
                        <td style="padding: 12px;"><strong>{{ $penilaian->periode_bulan }} {{ $penilaian->periode_tahun }}</strong></td>
                        <td style="padding: 12px;">
                            <strong>{{ $penilaian->pegawai->name }}</strong><br>
                            <small style="color: #7f8c8d;">NIP: {{ $penilaian->pegawai->nip }}</small>
                        </td>
                        <td style="padding: 12px;">
                            {{ $penilaian->penilai->name }}<br>
                            <small style="color: #7f8c8d;">{{ $penilaian->penilai->posisi }}</small>
                        </td>
                        <td style="padding: 12px; text-align: center; font-weight: bold; font-size: 1.1em; color: #2c3e50;">
                            {{ $penilaian->total_keseluruhan }}
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <span style="background-color: {{ $badgeColor }}; color: {{ $penilaian->grade_huruf === 'Sedang' ? '#2c3e50' : 'white' }}; padding: 4px 10px; border-radius: 12px; font-size: 0.85em; font-weight: bold;">
                                {{ $penilaian->grade_huruf }}
                            </span>
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <a href="{{ route('penilaian.show', $penilaian->id) }}" style="background-color: #2ecc71; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.9em; display: inline-block;">
                                Detail Nilai
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 30px; text-align: center; color: #7f8c8d;">
                            Belum ada laporan penilaian kinerja yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection