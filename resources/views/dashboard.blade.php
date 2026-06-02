@extends('layouts.app')

@section('content')
    
    @if (session('success'))
        <div class="alert-success">
            <strong>Sukses!</strong> {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h2>Selamat datang di Sistem Kepegawaian </h2>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
        
        <p>Gunakan menu navigasi di sebelah kiri untuk mengelola data dan pengajuan cuti Anda.</p>
        
        <div style="margin-top: 20px; padding: 15px; background-color: #e9ecef; border-radius: 5px;">
            <strong>Informasi Profil Anda:</strong>
            <ul>
                <li>Nama: {{ Auth::user()->name }}</li>
                <li>NIP: {{ Auth::user()->nip }}</li>
                <li>Unit Kerja: {{ Auth::user()->unit_kerja }}</li>
            </ul>
        </div>
    </div>

@endsection