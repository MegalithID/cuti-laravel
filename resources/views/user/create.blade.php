@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Tambah User Baru</h2>
        <a href="{{ route('user.index') }}" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em;">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="max-width: 700px; margin: 0 auto;">
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Nama Lengkap:</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">NIP:</label>
                <input type="text" name="nip" value="{{ old('nip') }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Email (Untuk Notifikasi):</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Password:</label>
                <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Role:</label>
                <select name="role" id="role_select" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="kanit" {{ old('role') == 'kanit' ? 'selected' : '' }}>Kanit</option>
                    <option value="kasi" {{ old('role') == 'kasi' ? 'selected' : '' }}>Kasi</option>
                    <option value="kabag" {{ old('role') == 'kabag' ? 'selected' : '' }}>Kabag</option>
                    <option value="sdm" {{ old('role') == 'sdm' ? 'selected' : '' }}>SDM</option>
                    <option value="direktur" {{ old('role') == 'direktur' ? 'selected' : '' }}>Direktur</option>
                    @if(Auth::user()->role === 'super_admin')
                    <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>Super Admin (IT)</option>
                @endif
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Unit Kerja:</label>
                <select name="unit_kerja" id="unit_kerja_select" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="">-- Pilih Unit Kerja --</option>
                    <option value="Umum" {{ old('unit_kerja') == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="IT" {{ old('unit_kerja') == 'IT' ? 'selected' : '' }}>IT</option>
                    <option value="Keuangan" {{ old('unit_kerja') == 'Keuangan' ? 'selected' : '' }}>Keuangan</option>
                    <option value="SDM" {{ old('unit_kerja') == 'SDM' ? 'selected' : '' }}>SDM</option>
                    <option value="Pusat" {{ old('unit_kerja') == 'Pusat' ? 'selected' : '' }}>Pusat</option>
                    <option value="Administrasi" {{ old('unit_kerja') == 'Administrasi' ? 'selected' : '' }}>Administrasi</option>
                    <option value="Pendaftaran" {{ old('unit_kerja') == 'Pendaftaran' ? 'selected' : '' }}>Pendaftaran</option>
                    <option value="Case Manager" {{ old('unit_kerja') == 'Case Manager' ? 'selected' : '' }}>Case Manager</option>
                    <option value="Dokter" {{ old('unit_kerja') == 'Dokter' ? 'selected' : '' }}>Dokter</option>
                    <option value="Penunjang Medis" {{ old('unit_kerja') == 'Penunjang Medis' ? 'selected' : '' }}>Penunjang Medis</option>
                    <option value="UGD" {{ old('unit_kerja') == 'UGD' ? 'selected' : '' }}>UGD</option>
                    <option value="Pelayanan Medis" {{ old('unit_kerja') == 'Pelayanan Medis' ? 'selected' : '' }}>Pelayanan Medis</option>
                    <option value="Kamar Bersalin" {{ old('unit_kerja') == 'Kamar Bersalin' ? 'selected' : '' }}>Kamar Bersalin</option>
                    <option value="Rawat Inap" {{ old('unit_kerja') == 'Rawat Inap' ? 'selected' : '' }}>Rawat Inap</option>
                    <option value="Rawat " {{ old('unit_kerja') == 'Rawat Inap' ? 'selected' : '' }}>Rawat Inap</option>
                    <option value="ICU" {{ old('unit_kerja') == 'ICU' ? 'selected' : '' }}>ICU</option>
                    <option value="Rumah Tangga" {{ old('unit_kerja') == 'Rumah Tangga' ? 'selected' : '' }}>Rumah Tangga</option>
                    <option value="Rumah Tangga 2" {{ old('unit_kerja') == 'Rumah Tangga 2' ? 'selected' : '' }}>Rumah Tangga 2</option>
                    <option value="NeoNatus" {{ old('unit_kerja') == 'NeoNatus' ? 'selected' : '' }}>NeoNatus</option>
                    <option value="Ruang Anak" {{ old('unit_kerja') == 'Ruang Anak' ? 'selected' : '' }}>Ruang Anak</option>
                    <option value="Laboratorium" {{ old('unit_kerja') == 'Laboratorium' ? 'selected' : '' }}>Laboratorium</option>
                    <option value="Rekam Medis" {{ old('unit_kerja') == 'Rekam Medis' ? 'selected' : '' }}>Rekam Medis</option>
                    <option value="Humas" {{ old('unit_kerja') == 'Humas' ? 'selected' : '' }}>Humas</option>
                    <option value="Kasir" {{ old('unit_kerja') == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="Farmasi" {{ old('unit_kerja') == 'Farmasi' ? 'selected' : '' }}>Farmasi</option>
                    <option value="Gizi" {{ old('unit_kerja') == 'Gizi' ? 'selected' : '' }}>Gizi</option>
                    <option value="UKS" {{ old('unit_kerja') == 'UKS' ? 'selected' : '' }}>UKS</option>
                </select>
            </div>

            <div id="form-posisi-container" style="display: none; margin-bottom: 15px; padding: 15px; background-color: #f8f9fa; border-radius: 4px; border-left: 4px solid #3498db;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Sub-Unit / Posisi:</label>
                <select name="posisi" id="posisi_dropdown" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 10px; background-color: white;">
                    <option value="">-- Pilih Posisi --</option>
                </select>

                <div id="input-posisi-baru-container" style="display: none;">
                    <label style="display: block; font-size: 0.85em; font-weight: 600; margin-bottom: 5px; color: #e67e22;">Ketik Posisi Baru:</label>
                    <input type="text" name="posisi_baru" id="posisi_baru" style="width: 100%; padding: 10px; border: 1px solid #e67e22; border-radius: 4px; box-sizing: border-box;">
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Atasan Langsung:</label>
                <select name="atasan_id" id="atasan_id" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="">-- Pilih Atasan (Opsional) --</option>
                </select>
                <small id="info_atasan" style="color: #3498db; font-size: 0.85em; display: none; margin-top: 5px;">*Hanya menampilkan atasan yang sesuai dengan role.</small>
            </div>

            <div style="margin-bottom: 15px; padding-top: 15px; border-top: 1px solid #eee;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Status Karyawan:</label>
                <select name="status_karyawan" id="status_karyawan" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="tetap" {{ old('status_karyawan') == 'tetap' ? 'selected' : '' }}>Karyawan Tetap</option>
                    <option value="kontrak" {{ old('status_karyawan') == 'kontrak' ? 'selected' : '' }}>Karyawan Kontrak</option>
                </select>
            </div>

            <div id="form-tanggal-kontrak" style="display: none; background-color: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #f1c40f; margin-bottom: 20px;">
                <div style="margin-bottom: 10px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Mulai Kontrak:</label>
                    <input type="date" name="tanggal_mulai_kontrak" id="tanggal_mulai_kontrak" value="{{ old('tanggal_mulai_kontrak') }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Selesai Kontrak:</label>
                    <input type="date" name="tanggal_selesai_kontrak" id="tanggal_selesai_kontrak" value="{{ old('tanggal_selesai_kontrak') }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                </div>
            </div>

            <button type="submit" style="width: 100%; padding: 12px 20px; background-color: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold;">
                Simpan User
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. DEKLARASI ELEMEN KONTRAK ---
            const statusDropdown = document.getElementById('status_karyawan');
            const formKontrak = document.getElementById('form-tanggal-kontrak');
            const inputMulai = document.getElementById('tanggal_mulai_kontrak');
            const inputSelesai = document.getElementById('tanggal_selesai_kontrak');
    
            // --- 2. DEKLARASI ELEMEN POSISI ---
            const roleDropdown = document.getElementById('role_select');
            const unitDropdown = document.getElementById('unit_kerja_select');
            const posisiContainer = document.getElementById('form-posisi-container');
            const posisiDropdown = document.getElementById('posisi_dropdown');
            const posisiBaruContainer = document.getElementById('input-posisi-baru-container');
            const inputPosisiBaru = document.getElementById('posisi_baru');
            const daftarPosisi = @json($daftarPosisi);
    
            // --- 3. DEKLARASI ELEMEN ATASAN (FITUR BARU) ---
            const atasanDropdown = document.getElementById('atasan_id');
            const infoAtasan = document.getElementById('info_atasan');
            const daftarAtasan = @json($daftarAtasan);
            // Mengambil nilai old jika ada error validasi atau saat mode edit
            const oldAtasanId = "{{ old('atasan_id', $user->atasan_id ?? '') }}"; 
            
            // Kamus Hirarki Atasan
            const hirarkiAtasan = {
                // Anda bisa menambahkan 'sdm' ke staff juga jika ada staff yang langsung lapor ke SDM
                'staff': ['kanit', 'kasi', 'sdm'], 
                
                // Tambahkan 'sdm' (dan 'kabag' jika perlu) sebagai atasan yang sah untuk Kanit
                'kanit': ['kasi', 'sdm', 'kabag'], 
                
                'kasi': ['kabag', 'sdm'], // Kasi juga mungkin bisa langsung ke SDM
                'sdm': ['kabag', 'direktur'],
                'kabag': ['direktur'],
                'direktur': [],
                'super_admin': []
            };
    
            // ==========================================
            // KUMPULAN FUNGSI-FUNGSI
            // ==========================================
    
            function toggleKontrak() {
                if (statusDropdown.value === 'kontrak') {
                    formKontrak.style.display = 'block';
                    inputMulai.required = true;
                    inputSelesai.required = true;
                } else {
                    formKontrak.style.display = 'none';
                    inputMulai.required = false;
                    inputSelesai.required = false;
                }
            }
    
            function togglePosisi() {
                if (roleDropdown.value === 'staff' && unitDropdown.value !== '') {
                    posisiContainer.style.display = 'block';
                    updatePosisiOptions(unitDropdown.value);
                } else {
                    posisiContainer.style.display = 'none';
                }
            }
    
            function updatePosisiOptions(unit) {
                posisiDropdown.innerHTML = '<option value="">-- Pilih Posisi --</option>';
                if (daftarPosisi[unit]) {
                    daftarPosisi[unit].forEach(p => {
                        let opt = document.createElement('option');
                        opt.value = p;
                        opt.text = p;
                        posisiDropdown.appendChild(opt);
                    });
                }
                let addOpt = document.createElement('option');
                addOpt.value = 'TAMBAH_BARU';
                addOpt.text = '+ Tambah Posisi Baru...';
                posisiDropdown.appendChild(addOpt);
            }
    
            function filterAtasanOtomatis() {
                const roleTerpilih = roleDropdown.value;
                const roleAtasanYangDiizinkan = hirarkiAtasan[roleTerpilih] || [];
    
                // Kosongkan dropdown atasan
                atasanDropdown.innerHTML = '<option value="">-- Pilih Atasan (Opsional) --</option>';
    
                // Jika role tidak butuh atasan (Direktur/Super Admin)
                if (roleAtasanYangDiizinkan.length === 0) {
                    atasanDropdown.disabled = true;
                    if (infoAtasan) infoAtasan.style.display = 'none';
                    return;
                }
    
                // Buka kunci dan tampilkan atasan yang sesuai
                atasanDropdown.disabled = false;
                if (infoAtasan) infoAtasan.style.display = 'block';
    
                daftarAtasan.forEach(function(atasan) {
                    if (roleAtasanYangDiizinkan.includes(atasan.role)) {
                        let option = document.createElement('option');
                        option.value = atasan.id;
                        // Tambahkan pengecekan agar jika unit kerja kosong, tidak muncul teks 'null'
                        let unitText = atasan.unit_kerja ? atasan.unit_kerja : 'Pusat'; 
                        option.text = atasan.name + ' (' + atasan.role.toUpperCase() + ' - Unit: ' + unitText + ')';
                        
                        if (atasan.id == oldAtasanId) {
                            option.selected = true;
                        }
                        
                        atasanDropdown.appendChild(option);
                    }
                });
            }
    
            // ==========================================
            // EVENT LISTENER (SAAT USER MENGKLIK SESUATU)
            // ==========================================
    
            posisiDropdown.addEventListener('change', function() {
                posisiBaruContainer.style.display = (this.value === 'TAMBAH_BARU') ? 'block' : 'none';
                inputPosisiBaru.required = (this.value === 'TAMBAH_BARU');
            });
    
            statusDropdown.addEventListener('change', toggleKontrak);
            unitDropdown.addEventListener('change', togglePosisi);
            
            // Ketika Role diganti, jalankan dua fungsi sekaligus (Posisi & Atasan)
            roleDropdown.addEventListener('change', function() {
                togglePosisi();
                filterAtasanOtomatis();
            });
    
            // ==========================================
            // INIT (JALANKAN SAAT HALAMAN PERTAMA KALI DIBUKA)
            // ==========================================
            toggleKontrak();
            togglePosisi();
            filterAtasanOtomatis();
        });
    </script>
@endsection