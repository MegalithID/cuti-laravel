<!DOCTYPE html>
<html>
<head>
    <title>Pemberitahuan Dokumen Baru</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Halo, {{ $user->name }}</h2>
    
    <p>Bagian SDM baru saja mengunggah dokumen baru untuk Anda ke dalam sistem.</p>
    
    <ul>
        <li><strong>Tipe Dokumen:</strong> {{ $dokumen->tipe_dokumen }}</li>
        <li><strong>Nama File:</strong> {{ $dokumen->file_name }}</li>
        <li><strong>Tanggal:</strong> {{ $dokumen->created_at->format('d M Y') }}</li>
    </ul>

    <p>File dokumen telah dilampirkan pada email ini. Anda juga dapat melihat dan mengunduhnya kapan saja melalui panel <strong>Daftar Dokumen</strong> di aplikasi kepegawaian kita.</p>

    <br>
    <p>Terima Kasih,<br><strong>Tim SDM / HRD</strong></p>
</body>
</html>