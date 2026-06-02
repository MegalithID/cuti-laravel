@extends('layouts.app')

@section('content')
<div style="margin-bottom: 20px;">
    <h2>Edit Profil Saya</h2>
    <a href="{{ route('profile.index') }}" style="text-decoration: none; color: #7f8c8d;">&larr; Kembali ke Profil</a>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px; text-align: center;">
            <label style="display: block; font-weight: bold; margin-bottom: 10px;">Foto Profil (Opsional)</label>
            @if($user->foto)
                <img src="{{ asset('storage/' . $user->foto) }}" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto;">
            @endif
            <input type="file" name="foto" accept="image/*" style="width: 100%; font-size: 0.9em;">
            <small style="color: #7f8c8d; display: block; margin-top: 5px;">Format: JPG, PNG (Maks. 2MB)</small>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Nama Lengkap:</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Email:</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Ubah Password: <small style="color: #7f8c8d;">(Kosongkan jika tidak ganti)</small></label>
            <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <button type="submit" style="width: 100%; padding: 12px; background: #2ecc71; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection