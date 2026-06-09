@extends('layouts.app')

@section('content')
<h2 style="margin-bottom: 20px;">
    {{ $isRiwayat ? 'Riwayat Pengajuan Cuti Saya' : 'Daftar Menunggu Persetujuan' }}
</h2>

@if (session('success'))
    <div style="background:#d4edda; padding:10px; border-radius:5px; margin-bottom:15px; color: #155724; border: 1px solid #c3e6cb;">
        <strong>Sukses!</strong> {{ session('success') }}
    </div>
@endif

<div class="card" style="overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
        <thead>
            <tr style="background-color: #f8f9fa; text-align: left;">
                <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">No</th>

                @if(!$isRiwayat)
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Nama Pegawai</th>
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">NIP</th>
                @endif

                <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Jenis Cuti</th>
                <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Tanggal</th>
                <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">Status & Riwayat</th>

                @if(!$isRiwayat)
                    <th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: center;">Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($cutis as $index => $cuti)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px; vertical-align: top;">{{ $cutis->firstItem() + $index }}</td>

                    @if(!$isRiwayat)
                        <td style="padding: 12px; vertical-align: top; font-weight: bold;">{{ $cuti->user->name ?? '-' }}</td>
                        <td style="padding: 12px; vertical-align: top;">{{ $cuti->user->nip ?? '-' }}</td>
                    @endif

                    <td style="padding: 12px; vertical-align: top;">
                        {{ $cuti->jenis_cuti }} <br>
                        <small style="color: gray;">
                            {{ $cuti->lama_cuti }} {{ ucfirst($cuti->satuan_waktu) }}
                        </small>
                        
                        {{-- MUNCULKAN INFO PENGGANTI JIKA ADA --}}
                        @if($cuti->keterangan_pengganti)
                            <div style="margin-top: 8px; font-size: 0.85em; color: #d35400; background: #fdf2e9; padding: 4px 8px; border-radius: 4px; border-left: 3px solid #e67e22;">
                                <strong>PIC:</strong> {{ $cuti->keterangan_pengganti }}
                            </div>
                        @endif
                    </td>

                    <td style="padding: 12px; vertical-align: top;">
                        {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d/m/Y') }} <br>
                        s/d <br>
                        {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d/m/Y') }}
                    </td>

                    <td style="padding: 12px; vertical-align: top;">
                        @php
                            $color = match($cuti->status) {
                                'disetujui' => '#2ecc71',
                                'ditolak' => '#e74c3c',
                                default => '#f1c40f'
                            };
                        @endphp

                        <div style="margin-bottom: 10px;">
                            <span style="background-color: {{ $color }}; color:white; padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold;">
                                {{ str_replace('_', ' ', strtoupper($cuti->status)) }}
                            </span>
                        </div>

                        {{-- FITUR LOG PERSETUJUAN --}}
                        <details>
                            <summary style="cursor:pointer; font-size: 0.85em; color: #3498db; outline: none; font-weight: 600;">Lihat Riwayat</summary>
                            <div style="margin-top: 8px; padding: 10px; background-color: #f8f9fa; border-radius: 4px; border: 1px solid #eee; font-size: 0.8em; color: #2c3e50;">
                                @if($cuti->logs && $cuti->logs->count() > 0)
                                    <ul style="padding-left: 15px; margin: 0;">
                                        @foreach($cuti->logs as $log)
                                            <li style="margin-bottom: 5px;">
                                                <strong style="color: #7f8c8d;">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/y H:i') }}</strong><br>
                                                {{ $log->catatan }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span style="color: #7f8c8d; font-style: italic;">Belum ada riwayat.</span>
                                @endif
                            </div>
                        </details>
                    </td>

                    @if(!$isRiwayat)
                    <td style="padding: 12px; text-align: center; vertical-align: top;">

                        {{-- 1. ATASAN (Kanit/Kasi/Kabag) --}}
                        @if(in_array(Auth::user()->role, ['kanit', 'kasi', 'kabag']) && $cuti->status === 'menunggu_atasan' && $cuti->approver_id === Auth::id())
                        <form action="{{ route('cuti.updateStatus', $cuti->id) }}" method="POST" style="display:inline;" onsubmit="return handleTerima(this, '{{ $cuti->user->role }}', '{{ $cuti->user->id }}', '{{ Auth::user()->role }}')">
                            @csrf
                            <input type="hidden" name="action" value="terima">
                            <input type="hidden" name="keterangan_pengganti">
                            <button type="submit" style="background-color: #2ecc71; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; margin-bottom: 5px;">
                                Terima
                            </button>
                        </form>
                        <form action="{{ route('cuti.updateStatus', $cuti->id) }}" method="POST" style="display:inline; margin-left:5px;" onsubmit="return handleTolak(this)">
                            @csrf
                            <input type="hidden" name="action" value="tolak">
                            <input type="hidden" name="catatan_penolakan">
                            <button type="submit" style="background-color: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                Tolak
                            </button>
                        </form>
                        @endif

                        {{-- 2. SDM / DIREKTUR --}}
                        @if(in_array(Auth::user()->role, ['sdm', 'direktur']) && str_contains($cuti->status, Auth::user()->role))
                        <form action="{{ route('cuti.updateStatus', $cuti->id) }}" method="POST" style="display:inline;" onsubmit="return handleTerima(this, '{{ $cuti->user->role }}', '{{ $cuti->user->id }}', '{{ Auth::user()->role }}')">
                            @csrf
                            <input type="hidden" name="action" value="terima">
                            <input type="hidden" name="keterangan_pengganti">
                            <button type="submit" style="background-color: #2ecc71; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; margin-bottom: 5px;">
                                Terima
                            </button>
                        </form>
                            <form action="{{ route('cuti.updateStatus', $cuti->id) }}" method="POST" style="display:inline; margin-left:5px;" onsubmit="return handleTolak(this)">
                                @csrf
                                <input type="hidden" name="action" value="tolak">
                                <input type="hidden" name="catatan_penolakan">
                                <button type="submit" style="background-color: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                    Tolak
                                </button>
                            </form>
                        @endif

                        {{-- 3. SUPER ADMIN (Tombol Dewa) --}}
                        @if(Auth::user()->role === 'super_admin' && !in_array($cuti->status, ['disetujui', 'ditolak']))
                            <form action="{{ route('cuti.updateStatus', $cuti->id) }}" method="POST" style="display:inline-block; margin-bottom: 5px;">
                                @csrf
                                <input type="hidden" name="action" value="force_terima">
                                <button type="submit" onclick="return confirm('⚡ PERINGATAN: Anda akan mem-Bypass semua atasan dan langsung Menyetujui (ACC Final) cuti ini. Lanjutkan?')" style="background:#e67e22; color:white; padding:6px 12px; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">
                                    ⚡ Force ACC
                                </button>
                            </form>
                            
                            {{-- Super Admin juga butuh tombol tolak --}}
                            <form action="{{ route('cuti.updateStatus', $cuti->id) }}" method="POST" style="display:inline-block; margin-left:5px;" onsubmit="return handleTolak(this)">
                                @csrf
                                <input type="hidden" name="action" value="tolak">
                                <input type="hidden" name="catatan_penolakan">
                                <button type="submit" style="background-color: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                    Tolak
                                </button>
                            </form>
                        @endif

                        {{-- 4. HAPUS DATA (Khusus SDM & Super Admin) --}}
                        @if(in_array(Auth::user()->role, ['sdm', 'super_admin']))
                            <form action="{{ route('cuti.destroy', $cuti->id) }}" method="POST" style="display:block; margin-top:5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background-color: #6c757d; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; width: 100%;" onclick="return confirm('Yakin ingin menghapus data cuti ini secara permanen?')">
                                    🗑️ Hapus Data
                                </button>
                            </form>
                        @endif

                    </td>
                    @endif
                </tr>

            @empty
                <tr>
                    <td colspan="{{ $isRiwayat ? '5' : '6' }}" style="padding: 20px; text-align: center; color: #7f8c8d;">
                        Tidak ada data cuti.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($cutis->hasPages())
        <div style="padding: 15px; background-color: #fcfcfc; border-top: 1px solid #edf2f7; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
            {{ $cutis->links() }}
        </div>
    @endif

</div>

<div id="modalPengganti" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: white; padding: 25px; border-radius: 8px; width: 90%; max-width: 420px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); font-family: sans-serif;">
        <h3 style="margin-bottom: 10px; color: #2c3e50;">📋 Tunjuk PIC Pengganti</h3>
        <p style="font-size: 0.9em; color: #7f8c8d; margin-bottom: 15px;">Silakan pilih pegawai dari unit kerja yang sama untuk mem-backup posisi Kanit selama masa cuti.</p>
        
        <label style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 0.9em; color: #34495e;">Daftar Pegawai Satu Unit:</label>
        <select id="select_pengganti_user" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 20px; background: white; font-size: 1em;">
            </select>
        
        <div style="text-align: right; display: flex; justify-content: flex-end; gap: 10px;">
            <button type="button" onclick="closeModalPengganti()" style="padding: 10px 15px; background: #95a5a6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Batal</button>
            <button type="button" id="btnKonfirmasiPengganti" style="padding: 10px 20px; background: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Setujui & Simpan</button>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    // Tangkap data bawahanByAtasan dari Laravel Controller
    const bawahanByAtasan = @json($bawahanByAtasan ?? []);
    let formYangAktif = null;
    
    function handleTolak(form) {
        let alasan = prompt('Masukkan alasan penolakan:');
        if (!alasan) return false;
        form.catatan_penolakan.value = alasan;
        return true;
    }
    
    function handleTerima(form, rolePemohon, pemohonId, roleApprover) {
        // HANYA munculkan modal jika yang cuti KANIT === DAN === yang menyetujui adalah KASI
        if (rolePemohon === 'kanit' && roleApprover === 'kasi') {
            
            formYangAktif = form; // Simpan referensi form yang sedang diklik
            
            const dropdownPengganti = document.getElementById('select_pengganti_user');
            dropdownPengganti.innerHTML = '<option value="">-- Pilih Pegawai --</option>';
            
            // Ambil daftar pegawai yang atasan_id nya adalah ID milik Kanit yang sedang cuti
            const daftarBawahan = bawahanByAtasan[pemohonId] || [];
            
            if (daftarBawahan.length === 0) {
                let opt = document.createElement('option');
                opt.value = "-";
                opt.text = "Tidak ada bawahan langsung untuk Kanit ini";
                dropdownPengganti.appendChild(opt);
            } else {
                // Masukkan data staf bawahan ke dalam dropdown select
                daftarBawahan.forEach(function(pegawai) {
                    let opt = document.createElement('option');
                    // Format teks komentar yang disimpan ke database
                    opt.value = pegawai.name + (pegawai.posisi ? ' (' + pegawai.posisi + ')' : '');
                    opt.text = pegawai.name + (pegawai.posisi ? ' - [' + pegawai.posisi + ']' : '');
                    dropdownPengganti.appendChild(opt);
                });
            }
            
            // Munculkan modal popup ke layar
            document.getElementById('modalPengganti').style.display = 'flex';
            return false; // Tahan form agar tidak langsung reload/submit
        }
        
        // Jika SDM yang memencet, atau yang cuti staff biasa, langsung submit normal!
        return true; 
    }
    
    function closeModalPengganti() {
        document.getElementById('modalPengganti').style.display = 'none';
        formYangAktif = null;
    }
    
    // Event khusus saat tombol "Setujui & Simpan" di dalam modal diklik
    document.getElementById('btnKonfirmasiPengganti').addEventListener('click', function() {
        if (formYangAktif) {
            const selectDropdown = document.getElementById('select_pengganti_user');
            const nilaiTerpilih = selectDropdown.value;
            
            if (!nilaiTerpilih) {
                alert('Silakan pilih salah satu nama pegawai sebagai pengganti sementara.');
                return;
            }
            
            // Masukkan nama pegawai terpilih ke dalam input hidden milik form asal
            formYangAktif.keterangan_pengganti.value = nilaiTerpilih;
            
            // Kirim form ke server
            formYangAktif.submit();
        }
    });
    </script>

@endsection