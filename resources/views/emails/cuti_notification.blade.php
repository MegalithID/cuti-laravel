<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Pengajuan Cuti</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; border-top: 4px solid #3498db;">
        <h2 style="color: #2c3e50;">Halo, Anda memiliki 1 dokumen cuti yang menunggu persetujuan.</h2>
        <p>Pegawai di bawah ini telah mengajukan cuti dan saat ini tongkat persetujuan berada di tangan Anda:</p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; width: 35%;">Nama Pegawai</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $cuti->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Unit Kerja</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $cuti->user->unit_kerja ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Jenis Cuti</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ ucfirst($cuti->jenis_cuti) }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Lama Cuti</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $cuti->lama_cuti }} {{ ucfirst($cuti->satuan_waktu) }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">Tanggal</td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d M Y') }} s/d 
                    {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d M Y') }}
                </td>
            </tr>
        </table>

        <p>Silakan login ke dalam Sistem Cuti Nirmala untuk meninjau dan memberikan keputusan (Terima/Tolak).</p>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ route('login') }}" style="background-color: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;">Buka Aplikasi Cuti</a>
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin-top: 30px; margin-bottom: 20px;">
        <small style="color: #7f8c8d;">Email ini dikirim secara otomatis oleh Sistem Cuti Nirmala. Mohon untuk tidak membalas email ini.</small>
    </div>
</body>
</html>