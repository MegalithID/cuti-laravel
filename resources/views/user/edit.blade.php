@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Edit Data Pegawai</h2>
        <a href="{{ request('redirect_to', route('user.index')) }}" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em;">
            &larr; Kembali
        </a>
        </a>
    </div>

    @if ($errors->any())
        <div class="alert-error" style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
            <ul style="margin-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Nama Lengkap:</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">NIP:</label>
                <input type="text" name="nip" value="{{ old('nip', $user->nip) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Email:</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Password: <small style="color: #7f8c8d;">(Kosongkan jika tidak ingin ganti)</small></label>
                <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Role:</label>
                <select name="role" id="role_select" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="kanit" {{ old('role', $user->role) == 'kanit' ? 'selected' : '' }}>Kanit</option>
                    <option value="kasi" {{ old('role', $user->role) == 'kasi' ? 'selected' : '' }}>Kasi</option>
                    <option value="sdm" {{ old('role', $user->role) == 'sdm' ? 'selected' : '' }}>SDM</option>
                    <option value="kabag" {{ old('role', $user->role) == 'kabag' ? 'selected' : '' }}>Kabag</option>
                    <option value="direktur" {{ old('role', $user->role) == 'direktur' ? 'selected' : '' }}>Direktur</option>
                    @if(Auth::user()->role === 'super_admin')
                    <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin (IT)</option>
                    @endif
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Atasan Langsung:</label>
                <select name="atasan_id" id="atasan_id" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="">-- Pilih Atasan (Opsional) --</option>
                    @foreach($daftarAtasan as $atasan)
                        <option value="{{ $atasan->id }}" {{ old('atasan_id', $user->atasan_id) == $atasan->id ? 'selected' : '' }}>
                            {{ $atasan->name }} ({{ strtoupper($atasan->role) }})
                        </option>
                    @endforeach
                </select>
                <small id="info_atasan" style="color: #3498db; font-size: 0.85em; display: none; margin-top: 5px;">*Hanya menampilkan atasan yang sesuai dengan role.</small>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Unit Kerja:</label>
                <select name="unit_kerja" id="unit_kerja_select" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="">-- Pilih Unit Kerja --</option>
                    <option value="Administrasi" {{ old('unit_kerja', $user->unit_kerja) == 'Administrasi' ? 'selected' : '' }}>Administrasi</option>
                    <option value="Keuangan" {{ old('unit_kerja', $user->unit_kerja) == 'Keuangan' ? 'selected' : '' }}>Keuangan</option>
                    <option value="Umum" {{ old('unit_kerja', $user->unit_kerja) == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Pendaftaran" {{ old('unit_kerja', $user->unit_kerja) == 'Pendaftaran' ? 'selected' : '' }}>Pendaftaran</option>
                    <option value="Case Manager" {{ old('unit_kerja', $user->unit_kerja) == 'Case Manager' ? 'selected' : '' }}>Case Manager</option>
                    <option value="Dokter" {{ old('unit_kerja', $user->unit_kerja) == 'Dokter' ? 'selected' : '' }}>Dokter</option>
                    <option value="Penunjang Medis" {{ old('unit_kerja', $user->unit_kerja) == 'Penunjang Medis' ? 'selected' : '' }}>Penunjang Medis</option>
                    <option value="Rawat Jalan" {{ old('unit_kerja', $user->unit_kerja) == 'Rawat Jalan' ? 'selected' : '' }}>Rawat Jalan</option>
                    <option value="UGD" {{ old('unit_kerja', $user->unit_kerja) == 'UGD' ? 'selected' : '' }}>UGD</option>
                    <option value="Pelayanan Medis" {{ old('unit_kerja', $user->unit_kerja) == 'Pelayanan Medis' ? 'selected' : '' }}>Pelayanan Medis</option>
                    <option value="Kamar Bersalin" {{ old('unit_kerja', $user->unit_kerja) == 'Kamar Bersalin' ? 'selected' : '' }}>Kamar Bersalin</option>
                    <option value="Rawat Inap" {{ old('unit_kerja', $user->unit_kerja) == 'Rawat Inap' ? 'selected' : '' }}>Rawat Inap</option>
                    <option value="ICU" {{ old('unit_kerja', $user->unit_kerja) == 'ICU' ? 'selected' : '' }}>ICU</option>
                    <option value="Rumah Tangga" {{ old('unit_kerja', $user->unit_kerja) == 'Rumah Tangga' ? 'selected' : '' }}>Rumah Tangga</option>
                    <option value="Rumah Tangga 2" {{ old('unit_kerja', $user->unit_kerja) == 'Rumah Tangga 2' ? 'selected' : '' }}>Rumah Tangga 2</option>
                    <option value="NeoNatus" {{ old('unit_kerja', $user->unit_kerja) == 'NeoNatus' ? 'selected' : '' }}>NeoNatus</option>
                    <option value="Ruang Anak" {{ old('unit_kerja', $user->unit_kerja) == 'Ruang Anak' ? 'selected' : '' }}>Ruang Anak</option>
                    <option value="Laboratorium" {{ old('unit_kerja', $user->unit_kerja) == 'Laboratorium' ? 'selected' : '' }}>Laboratorium</option>
                    <option value="Rekam Medis" {{ old('unit_kerja', $user->unit_kerja) == 'Rekam Medis' ? 'selected' : '' }}>Rekam Medis</option>
                    <option value="Humas" {{ old('unit_kerja', $user->unit_kerja) == 'Humas' ? 'selected' : '' }}>Humas</option>
                    <option value="Kasir" {{ old('unit_kerja', $user->unit_kerja) == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="Farmasi" {{ old('unit_kerja', $user->unit_kerja) == 'Farmasi' ? 'selected' : '' }}>Farmasi</option>
                    <option value="Gizi" {{ old('unit_kerja', $user->unit_kerja) == 'Gizi' ? 'selected' : '' }}>Gizi</option>
                    <option value="IT" {{ old('unit_kerja', $user->unit_kerja) == 'IT' ? 'selected' : '' }}>IT</option>
                    <option value="UKS" {{ old('unit_kerja', $user->unit_kerja) == 'UKS' ? 'selected' : '' }}>UKS</option>
                </select>
                </select>
            </div>

            <div id="form-posisi-container" style="display: none; margin-bottom: 25px; padding: 15px; background-color: #f8f9fa; border-radius: 4px; border-left: 4px solid #3498db;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Pilih Sub-Unit / Posisi:</label>
                <select name="posisi" id="posisi_dropdown" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 10px; background-color: white;">
                    <option value="">-- Pilih Posisi --</option>
                </select>

                <div id="input-posisi-baru-container" style="display: none;">
                    <label style="display: block; font-size: 0.85em; font-weight: 600; margin-bottom: 5px; color: #e67e22;">Ketik Nama Posisi Baru:</label>
                    <input type="text" name="posisi_baru" id="posisi_baru" placeholder="Contoh: Kebersihan, Keamanan..." style="width: 100%; padding: 10px; border: 1px solid #e67e22; border-radius: 4px; box-sizing: border-box;">
                </div>
            </div>

            <div style="margin-bottom: 15px; padding-top: 15px; border-top: 1px solid #eee;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Status Karyawan:</label>
                <select name="status_karyawan" id="status_karyawan" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                    <option value="tetap" {{ old('status_karyawan', $user->status_karyawan) == 'tetap' ? 'selected' : '' }}>Karyawan Tetap</option>
                    <option value="kontrak" {{ old('status_karyawan', $user->status_karyawan) == 'kontrak' ? 'selected' : '' }}>Karyawan Kontrak</option>
                </select>
            </div>

            <div id="form-tanggal-kontrak" style="display: none; background-color: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 4px solid #f1c40f; margin-bottom: 20px;">
                <div style="margin-bottom: 10px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Tanggal Mulai Kontrak:</label>
                    <input type="date" name="tanggal_mulai_kontrak" id="tanggal_mulai_kontrak" 
                           value="{{ old('tanggal_mulai_kontrak', $user->tanggal_mulai_kontrak ? \Carbon\Carbon::parse($user->tanggal_mulai_kontrak)->format('Y-m-d') : '') }}" 
                           style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #2c3e50;">Tanggal Selesai Kontrak:</label>
                    <input type="date" name="tanggal_selesai_kontrak" id="tanggal_selesai_kontrak" 
                           value="{{ old('tanggal_selesai_kontrak', $user->tanggal_selesai_kontrak ? \Carbon\Carbon::parse($user->tanggal_selesai_kontrak)->format('Y-m-d') : '') }}" 
                           style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
            </div>

            <button type="submit" style="width: 100%; padding: 12px 20px; background-color: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold;">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
        
            // =========================
            // ELEMENT
            // =========================
            const statusDropdown = document.getElementById('status_karyawan');
            const formKontrak = document.getElementById('form-tanggal-kontrak');
        
            const roleDropdown = document.getElementById('role_select');
            const unitDropdown = document.getElementById('unit_kerja_select');
        
            const posisiContainer = document.getElementById('form-posisi-container');
            const posisiDropdown = document.getElementById('posisi_dropdown');
        
            const posisiBaruContainer = document.getElementById('input-posisi-baru-container');
            const inputPosisiBaru = document.getElementById('posisi_baru');
        
            const atasanDropdown = document.getElementById('atasan_id');
            const infoAtasan = document.getElementById('info_atasan');
        
            // =========================
            // DATA DARI LARAVEL
            // =========================
            const daftarPosisi = @json($daftarPosisi ?? []);
            const daftarAtasan = @json($daftarAtasan ?? []);
        
            const posisiSekarang = "{{ old('posisi', $user->posisi ?? '') }}";
            const oldAtasanId = "{{ old('atasan_id', $user->atasan_id ?? '') }}";
        
            // =========================
            // HIRARKI ATASAN
            // =========================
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
        
            // =========================
            // TOGGLE FORM KONTRAK
            // =========================
            function toggleKontrakForm() {
                if (statusDropdown && statusDropdown.value === 'kontrak') {
                    formKontrak.style.display = 'block';
                } else if(formKontrak) {
                    formKontrak.style.display = 'none';
                }
            }
        
            // =========================
            // CEK VISIBILITY POSISI
            // =========================
            function checkPosisiVisibility() {
                if (
                    roleDropdown &&
                    unitDropdown &&
                    roleDropdown.value === 'staff' &&
                    unitDropdown.value !== ''
                ) {
                    posisiContainer.style.display = 'block';
                    updatePosisiOptions(unitDropdown.value);
                } else {
                    posisiContainer.style.display = 'none';
                }
            }
        
            // =========================
            // UPDATE POSISI
            // =========================
            function updatePosisiOptions(unitKerja) {
        
                posisiDropdown.innerHTML =
                    '<option value="">-- Pilih Posisi --</option>';
        
                if (daftarPosisi[unitKerja]) {
        
                    daftarPosisi[unitKerja].forEach(function (posisi) {
        
                        let option = document.createElement('option');
        
                        option.value = posisi;
                        option.text = posisi;
        
                        // selected saat edit
                        if (posisi === posisiSekarang) {
                            option.selected = true;
                        }
        
                        posisiDropdown.appendChild(option);
                    });
                }
        
                // opsi tambah baru
                let optionBaru = document.createElement('option');
        
                optionBaru.value = 'TAMBAH_BARU';
                optionBaru.text = '+ Tambah Posisi Baru...';
                optionBaru.style.color = '#e67e22';
        
                posisiDropdown.appendChild(optionBaru);
        
                // jika posisi sekarang tidak ada di daftar
                if (
                    posisiSekarang &&
                    !Array.from(posisiDropdown.options).some(
                        option => option.value === posisiSekarang
                    )
                ) {
                    posisiDropdown.value = 'TAMBAH_BARU';
                    posisiBaruContainer.style.display = 'block';
                    inputPosisiBaru.value = posisiSekarang;
                    inputPosisiBaru.setAttribute('required', 'required');
                }
            }
        
            // =========================
            // FILTER ATASAN
            // =========================
            function filterAtasanOtomatis() {
        
                const roleTerpilih = roleDropdown.value;
                const roleAtasanYangDiizinkan =
                    hirarkiAtasan[roleTerpilih] || [];
        
                atasanDropdown.innerHTML =
                    '<option value="">-- Pilih Atasan (Opsional) --</option>';
        
                // tidak punya atasan
                if (roleAtasanYangDiizinkan.length === 0) {
        
                    atasanDropdown.disabled = true;
        
                    if(infoAtasan){
                        infoAtasan.style.display = 'none';
                    }
        
                    return;
                }
        
                atasanDropdown.disabled = false;
        
                if(infoAtasan){
                    infoAtasan.style.display = 'block';
                }
        
                daftarAtasan.forEach(function (atasan) {
        
                    if (
                        roleAtasanYangDiizinkan.includes(atasan.role)
                    ) {
        
                        let option = document.createElement('option');
                        let unitText = atasan.unit_kerja ? atasan.unit_kerja : 'Pusat';
        
                        option.value = atasan.id;
                        option.text =
                            atasan.name +
                            ' (' +
                            atasan.role.toUpperCase() +
                            ' - Unit: ' +
                            unitText +
                            ')';
        
                        // selected saat edit
                        if (atasan.id == oldAtasanId) {
                            option.selected = true;
                        }
        
                        atasanDropdown.appendChild(option);
                    }
                });
            }
        
            // =========================
            // EVENT LISTENER
            // =========================
        
            if (statusDropdown) {
                statusDropdown.addEventListener(
                    'change',
                    toggleKontrakForm
                );
            }
        
            if (roleDropdown) {
                roleDropdown.addEventListener(
                    'change',
                    function () {
                        checkPosisiVisibility();
                        filterAtasanOtomatis();
                    }
                );
            }
        
            if (unitDropdown) {
                unitDropdown.addEventListener(
                    'change',
                    checkPosisiVisibility
                );
            }
        
            if (posisiDropdown) {
        
                posisiDropdown.addEventListener(
                    'change',
                    function () {
        
                        if (this.value === 'TAMBAH_BARU') {
        
                            posisiBaruContainer.style.display = 'block';
        
                            inputPosisiBaru.setAttribute(
                                'required',
                                'required'
                            );
        
                        } else {
        
                            posisiBaruContainer.style.display = 'none';
        
                            inputPosisiBaru.removeAttribute(
                                'required'
                            );
                        }
                    }
                );
            }
        
            // =========================
            // INIT
            // =========================
            toggleKontrakForm();
            checkPosisiVisibility();
            filterAtasanOtomatis();
        
        });
        </script>
@endsection