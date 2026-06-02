<!DOCTYPE html>
<html>
<body>
    <h2>Halo, {{ $user->name }}</h2>
    <p>Kami ingin menginformasikan bahwa masa kontrak kerja Anda di <strong>{{ $user->unit_kerja }}</strong> akan berakhir dalam <strong>{{ $sisaHari }} hari</strong> lagi.</p>
    <p>Tanggal Berakhir: {{ $user->tanggal_selesai_kontrak->format('d F Y') }}</p>
    <p>Mohon segera berkoordinasi dengan bagian SDM untuk proses selanjutnya.</p>
    <br>
    <p>Terima kasih,<br>Sistem SDM Nirmala</p>
</body>
</html>