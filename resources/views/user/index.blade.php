@extends('layouts.app')

@section('content')
    <style>
        /* Dropdown Styling */
        .action-dropdown { position: relative; display: inline-block; }
        .dropdown-btn {
            background: #f8f9fa; border: 1px solid #dee2e6; padding: 5px 12px;
            border-radius: 4px; cursor: pointer; font-size: 1.2em; color: #6c757d; transition: 0.2s;
        }
        .dropdown-btn:hover { background: #e9ecef; }
        .dropdown-content {
            display: none; position: absolute; right: 0; background-color: white;
            min-width: 160px; box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 100; border-radius: 4px; overflow: hidden; border: 1px solid #ddd;
        }
        .dropdown-content a, .dropdown-content button {
            color: #333; padding: 10px 15px; text-decoration: none; display: block;
            font-size: 14px; text-align: left; width: 100%; border: none; background: none; cursor: pointer;
        }
        .dropdown-content a:hover, .dropdown-content button:hover { background-color: #f1f1f1; }
        .dropdown-content .delete-btn { color: #e74c3c; }
        .dropdown-content .delete-btn:hover { background-color: #fdf2f2; }
        .show { display: block; }
        
        /* Search Bar Hover */
        .search-container:focus-within { border-color: #3498db !important; box-shadow: 0 0 0 2px rgba(52,152,219,0.2); }
    </style>

    {{-- Top Control Panel --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); border: 1px solid #edf2f7;">
        
        <h2 style="margin: 0; color: #2c3e50; font-size: 1.5em; font-weight: 600;">Manajemen Pegawai</h2>
        
        <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            
         
            <form action="{{ route('user.index') }}" method="GET" style="display: flex; gap: 10px; margin: 0; align-items: center; flex-wrap: wrap;">
                <div class="search-container" style="display: flex; align-items: center; background: #fff; border: 1px solid #cbd5e0; border-radius: 6px; overflow: hidden; transition: all 0.2s;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIP, Nama, atau Unit..." style="padding: 10px 15px; border: none; outline: none; width: 220px; font-size: 0.9em; color: #4a5568;">
                    <button type="submit" style="padding: 10px 15px; background: #f8f9fa; border: none; border-left: 1px solid #cbd5e0; cursor: pointer; color: #718096; transition: background 0.2s;">
                        🔍
                    </button>
                </div>

                {{-- Filter Cuti --}}
                @if(in_array(Auth::user()->role, ['sdm', 'super_admin']))
                    <select name="filter" onchange="this.form.submit()" style="padding: 10.5px 15px; border-radius: 6px; border: 1px solid #cbd5e0; color: #4a5568; background-color: white; outline: none; cursor: pointer; font-size: 0.9em;">
                        <option value="">Semua Pegawai</option>
                        <option value="mengajukan_cuti" {{ request('filter') == 'mengajukan_cuti' ? 'selected' : '' }}>
                            📝 Yang Mengajukan Cuti
                        </option>
                    </select>
                @endif
            </form>

            <a href="{{ route('user.create') }}" style="padding: 11px 20px; background-color: #3498db; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 0.9em; box-shadow: 0 2px 4px rgba(52,152,219,0.3); transition: background 0.2s; white-space: nowrap;">
                + Tambah User
            </a>
        </div>
    </div>

    @if(in_array(Auth::user()->role, ['sdm', 'super_admin']))
    <form action="{{ route('user.resetAllCuti') }}" method="POST" style="display: inline-block;" onsubmit="return confirmResetAll()">
        @csrf
        <input type="hidden" name="jumlah_reset" id="jumlah_reset_input">
        <button type="submit" style="background-color: #e67e22; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: 600; margin-bottom: 20px; font-size: 0.9em;">
            ⚠️ Reset Jatah Cuti Masal
        </button>
    </form>
    @endif

    {{-- Alert Messages --}}
    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 12px; margin-bottom: 20px; border-radius: 6px; border: 1px solid #c3e6cb;">
            <strong>Sukses!</strong> {{ session('success') }}
        </div>
    @endif

    <div class="card" style="background-color: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #edf2f7;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 900px;">
                <thead>
                    <tr style="background-color: #f8f9fa; border-bottom: 2px solid #edf2f7;">
                        <th style="padding: 15px 20px; text-align: left; color: #718096; font-size: 0.85em; text-transform: uppercase;">No</th>
                        <th style="padding: 15px; text-align: left; color: #718096; font-size: 0.85em; text-transform: uppercase;">Pegawai</th>
                        <th style="padding: 15px; text-align: left; color: #718096; font-size: 0.85em; text-transform: uppercase;">NIP & Email</th>
                        <th style="padding: 15px; text-align: left; color: #718096; font-size: 0.85em; text-transform: uppercase;">Role & Unit</th>
                        <th style="padding: 15px; text-align: left; color: #718096; font-size: 0.85em; text-transform: uppercase;">Status Kontrak</th>
                        <th style="padding: 15px 20px; text-align: center; color: #718096; font-size: 0.85em; text-transform: uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        @php
                            $rowStyle = '';
                            $statusText = 'Karyawan Tetap';
                            $badgeStyle = 'background-color: #defadb; color: #1f8b24;'; 
                            
                            if ($user->status_karyawan === 'kontrak' && $user->tanggal_selesai_kontrak) {
                                $hariIni = \Carbon\Carbon::now()->startOfDay();
                                $tglSelesai = $user->tanggal_selesai_kontrak->startOfDay();
                                $selisihHari = $hariIni->diffInDays($tglSelesai, false);
                                
                                $statusText = 'Kontrak: ' . $user->tanggal_selesai_kontrak->format('d/m/y');
                                $badgeStyle = 'background-color: #e3f2fd; color: #1976d2;'; 
                                
                                if ($selisihHari < 0) {
                                    $rowStyle = 'background-color: #fff5f5;';
                                    $badgeStyle = 'background-color: #fed7d7; color: #c53030;';
                                    $statusText = 'Kontrak Habis';
                                } elseif ($selisihHari <= 30) {
                                    $rowStyle = 'background-color: #fffaf0;';
                                    $badgeStyle = 'background-color: #feebc8; color: #c05621;';
                                    $statusText = 'Sisa ' . $selisihHari . ' Hari';
                                }
                            }
                        @endphp
                        
                        {{-- Hover style is applied via inline transition for smoothness --}}
                        <tr style="border-bottom: 1px solid #edf2f7; {{ $rowStyle }} transition: background 0.2s;" onmouseover="this.style.backgroundColor='#f7fafc'" onmouseout="this.style.backgroundColor='{{ $rowStyle ? str_replace('background-color: ', '', rtrim($rowStyle, ';')) : 'transparent' }}'">
                            {{-- Karena dipaginasi, kita hitung nomor urut yang benar --}}
                            <td style="padding: 15px 20px; color: #4a5568;">{{ $users->firstItem() + $index }}</td>
                            <td style="padding: 15px;">
                                <div style="font-weight: 600; color: #2d3748;">{{ $user->name }}</div>
                            </td>
                            <td style="padding: 15px;">
                                <div style="font-size: 0.9em; color: #4a5568; font-weight: 500;">{{ $user->nip }}</div>
                                <div style="font-size: 0.8em; color: #a0aec0;">{{ $user->email }}</div>
                            </td>
                            <td style="padding: 15px;">
                                <span style="background-color: #edf2f7; padding: 3px 10px; border-radius: 12px; font-size: 0.75em; font-weight: bold; color: #4a5568; display: inline-block;">
                                    {{ strtoupper($user->role) }}
                                </span>
                                <div style="font-size: 0.85em; color: #718096; margin-top: 6px;">{{ $user->unit_kerja }}</div>
                            </td>
                            <td style="padding: 15px;">
                                <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.75em; font-weight: bold; {{ $badgeStyle }} display: inline-block;">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td style="padding: 15px 20px; text-align: center;">
                                <div class="action-dropdown">
                                    <button class="dropdown-btn" onclick="toggleDropdown(event, 'dropdown-{{ $user->id }}')">⋮</button>
                                    <div id="dropdown-{{ $user->id }}" class="dropdown-content">
                                        <a href="{{ route('user.dokumen', $user->id) }}">📄 Lihat Dokumen</a>
                                        <a href="{{ route('user.edit', $user->id) }}?redirect_to={{ urlencode(request()->fullUrl()) }}">✏️ Edit User</a>
                                        <a href="{{ route('master_gaji.edit', $user->id) }}">💰 Atur Gaji</a>
                                        
                                        @if(Auth::user()->role === 'super_admin')
                                            <button type="button" onclick="handleResetCutiAction('{{ $user->id }}', '{{ $user->name }}')">🔄 Atur Cuti</button>
                                            
                                            <form id="form-cuti-{{ $user->id }}" action="{{ route('user.resetCuti', $user->id) }}" method="POST" style="display:none;">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="sisa_cuti" id="input-cuti-{{ $user->id }}">
                                            </form>
                                        @endif

                                        <hr style="border: 0; border-top: 1px solid #eee; margin: 5px 0;">
                                        
                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="delete-btn">🗑️ Hapus User</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 50px; text-align: center; color: #a0aec0; font-size: 1.1em;">
                                🔍 Tidak ada data pegawai ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginasi "Next / Prev" (muncul jika data lebih dari 10) --}}
        @if ($users->hasPages())
            <div style="padding: 15px 20px; background-color: #fcfcfc; border-top: 1px solid #edf2f7;">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <script>
        function toggleDropdown(event, id) {
            event.stopPropagation();
            document.querySelectorAll('.dropdown-content').forEach(d => {
                if(d.id !== id) d.classList.remove('show');
            });
            document.getElementById(id).classList.toggle('show');
        }

        window.onclick = function(event) {
            if (!event.target.matches('.dropdown-btn')) {
                document.querySelectorAll('.dropdown-content').forEach(d => d.classList.remove('show'));
            }
        }

        function handleResetCutiAction(id, name) {
            let jumlah = prompt('Ubah Jatah Cuti untuk ' + name + ':', '12');
            if (jumlah !== null && jumlah.trim() !== '' && !isNaN(jumlah)) {
                document.getElementById('input-cuti-' + id).value = parseInt(jumlah);
                document.getElementById('form-cuti-' + id).submit();
            } else if (jumlah !== null) {
                alert('Masukkan angka yang valid.');
            }
        }

        function confirmResetAll() {
            let jumlah = prompt("PERINGATAN: Anda akan meriset jatah cuti SELURUH PEGAWAI sekaligus.\n\nMasukkan jumlah jatah cuti baru (misal: 12):", "12");
            if (jumlah !== null && jumlah.trim() !== "" && !isNaN(jumlah)) {
                document.getElementById('jumlah_reset_input').value = jumlah;
                return confirm("Apakah Anda yakin ingin mengubah jatah cuti SEMUA PEGAWAI menjadi " + jumlah + " hari? Tindakan ini tidak bisa dibatalkan.");
            }
            return false;
        }
    </script>
@endsection