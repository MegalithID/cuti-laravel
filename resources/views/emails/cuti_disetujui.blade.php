<!DOCTYPE html>
<html>
<head>
    <title>Cuti Disetujui</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Halo, {{ $cuti->user->name }}</h2>
    
    <p>Selamat! Pengajuan cuti Anda telah disetujui sepenuhnya oleh Direktur.</p>

    <div style="background-color: #f9f9f9; padding: 15px; border-left: 4px solid #4CAF50; margin-bottom: 20px;">
        <strong>Detail Cuti:</strong><br>
        Jenis Cuti: {{ $cuti->jenis_cuti }}<br>
        Lama Cuti: {{ $cuti->lama_cuti }} {{ ucfirst($cuti->satuan_waktu) }}<br>
        Tanggal: {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d/m/Y') }}<br>
    </div>

    <p>Silakan nikmati waktu cuti Anda. Jika ada pertanyaan, silakan hubungi bagian SDM.</p>
    
    <br>
    <p>Terima kasih,<br><strong>Sistem HRD & SDM</strong></p>
</body>
</html>