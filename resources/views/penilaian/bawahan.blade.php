@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Staf / Bawahan Saya</h2>
    <p>Silakan pilih staf untuk melakukan penilaian kinerja rutin.</p>

    <div class="card" style="padding: 20px; border-radius: 8px; background: white;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Staf</th>
                    <th style="width: 13%;">NIP</th>
                    <th>Posisi / Unit</th>
                    <th style="width: 120px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bawahans as $index => $staf)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $staf->name }}</strong></td>
                        <td>{{ $staf->nip }}</td>
                        <td>{{ $staf->posisi }} - {{ $staf->unit_kerja }}</td>
                        <td style="text-align:center;">
                            <a href="{{ route('penilaian.create', $staf->id) }}"
                               style="
                                    display:inline-block;
                                    background:#3498db;
                                    color:white;
                                    padding:8px 12px;
                                    border-radius:4px;
                                    text-decoration:none;
                                    white-space:nowrap;
                               ">
                                Nilai Kinerja
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Anda tidak memiliki staf/bawahan di bawah supervisi Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection