@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Pengaturan Gaji Pokok: {{ $user->name }}</h2>
    <a href="{{ route('user.index') }}" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em;">
        &larr; Kembali ke Daftar Pegawai
    </a>
</div>

@if ($errors->any())
    <div class="alert-error" style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <ul style="margin-left: 20px; margin-bottom: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <form action="{{ route('master_gaji.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            
            {{-- KOLOM PENDAPATAN (KIRI) --}}
            <div style="flex: 1; min-width: 300px; background-color: #f0f8ff; padding: 20px; border-radius: 8px; border-top: 4px solid #3498db;">
                <h3 style="color: #2c3e50; margin-bottom: 20px;">💰 Komponen Pendapatan (+)</h3>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Gaji Pokok (Rp):</label>
                    <input type="number" name="gaji_pokok" value="{{ old('gaji_pokok', $masterGaji->gaji_pokok) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 1.1em;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Tunjangan Jabatan (Rp):</label>
                    <input type="number" name="tj_jabatan" value="{{ old('tj_jabatan', $masterGaji->tj_jabatan) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Tunjangan Fungsional (Rp):</label>
                    <input type="number" name="tj_fungsional" value="{{ old('tj_fungsional', $masterGaji->tj_fungsional) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Tunjangan Makan (Rp):</label>
                    <input type="number" name="t_makan" value="{{ old('t_makan', $masterGaji->t_makan) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px;">
                </div>
            </div>

            {{-- KOLOM POTONGAN (KANAN) --}}
            <div style="flex: 1; min-width: 300px; background-color: #fff9f9; padding: 20px; border-radius: 8px; border-top: 4px solid #e74c3c;">
                <h3 style="color: #2c3e50; margin-bottom: 20px;">📉 Komponen Potongan (-)</h3>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Potongan BPJS Kesehatan (Rp):</label>
                    <input type="number" name="p_kes" value="{{ old('p_kes', $masterGaji->p_kes) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Potongan BPJS Ketenagakerjaan (Rp):</label>
                    <input type="number" name="p_tk" value="{{ old('p_tk', $masterGaji->p_tk) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">PPH 21 / Pajak (Rp):</label>
                    <input type="number" name="pph21" value="{{ old('pph21', $masterGaji->pph21) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Potongan Zakat (Rp):</label>
                    <input type="number" name="zakat" value="{{ old('zakat', $masterGaji->zakat) }}" required min="0" style="width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px;">
                </div>
            </div>

        </div>

        <button type="submit" style="margin-top: 25px; width: 100%; padding: 15px; background-color: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; text-transform: uppercase;">
            💾 Simpan Pengaturan Gaji
        </button>
    </form>
</div>
@endsection