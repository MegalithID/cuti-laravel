@extends('layouts.app')

@section('content')
<div style="margin-bottom: 25px;">
    <h2>Profil Saya</h2>
</div>

@if (session('success'))
    <div style="background:#d4edda; padding:15px; border-radius:5px; margin-bottom:20px; color: #155724; border: 1px solid #c3e6cb;">
        <strong>Sukses!</strong> {{ session('success') }}
    </div>
@endif

<div class="card" style="max-width: 800px; margin: 0 auto; padding: 30px;">
    <div style="display: flex; flex-wrap: wrap; gap: 30px; align-items: center;">
        
        <div style="flex: 0 0 150px; text-align: center;">
            @if($user->foto)
                <img src="{{ asset('storage/' . $user->foto) }}" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #f8f9fa; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            @else
                <div style="width: 150px; height: 150px; border-radius: 50%; background: #3498db; color: white; display: flex; align-items: center; justify-content: center; font-size: 4em; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
        </div>

        <div style="flex: 1; min-width: 250px;">
            <h1 style="margin: 0; color: #2c3e50;">{{ $user->name }}</h1>
            <p style="color: #7f8c8d; font-size: 1.1em; margin: 5px 0;">{{ $user->nip }} | {{ ucfirst($user->role) }}</p>
            <span style="display: inline-block; padding: 5px 12px; background: #e8f4fd; color: #3498db; border-radius: 20px; font-size: 0.9em; font-weight: bold;">
                {{ $user->unit_kerja }}
            </span>
            <div style="margin-top: 20px;">
                <a href="{{ route('profile.edit') }}" style="text-decoration: none; padding: 10px 20px; background: #3498db; color: white; border-radius: 5px; font-weight: bold; display: inline-block;">
                    Edit Profil
                </a>
            </div>
        </div>
    </div>

    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div>
            <label style="color: #95a5a6; font-size: 0.85em; display: block; margin-bottom: 5px;">Email</label>
            <span style="font-weight: 600; color: #2c3e50;">{{ $user->email }}</span>
        </div>
        <div>
            <label style="color: #95a5a6; font-size: 0.85em; display: block; margin-bottom: 5px;">Status Karyawan</label>
            <span style="font-weight: 600; color: #2c3e50;">{{ ucfirst($user->status_karyawan) }}</span>
        </div>
        @if($user->status_karyawan === 'kontrak')
        <div>
            <label style="color: #95a5a6; font-size: 0.85em; display: block; margin-bottom: 5px;">Selesai Kontrak</label>
            <span style="font-weight: 600; color: #e67e22;">{{ $user->tanggal_selesai_kontrak ? $user->tanggal_selesai_kontrak->format('d M Y') : '-' }}</span>
        </div>
        <div style="background-color: #e8f4fd; border-left: 4px solid #3498db; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
            <h4 style="margin: 0; color: #2c3e50;">Informasi Cuti</h4>
            <p style="margin: 5px 0 0 0; color: #34495e;">
                Sisa Cuti Tahunan Anda saat ini: 
                <strong style="font-size: 1.2em; color: #e74c3c;">{{ Auth::user()->sisa_cuti }} Hari</strong>
            </p>
            <small style="color: #7f8c8d;">*Cuti selain cuti tahunan (Melahirkan, Sakit, dll) tidak memotong jatah ini.</small>
        </div>
        @endif
    </div>
</div>
@endsection