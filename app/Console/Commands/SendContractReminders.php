<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Mail\PengingatKontrakMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendContractReminders extends Command
{
    // Nama perintah yang akan dipanggil
    protected $signature = 'kontrak:cek-pengingat';
    protected $description = 'Cek kontrak yang akan habis dalam 30 dan 10 hari';

    public function handle()
    {
        $hariIni = Carbon::now()->startOfDay();

        // Cari user kontrak yang selesainya pas 30 atau 10 hari lagi
        $users = User::where('status_karyawan', 'kontrak')
            ->whereNotNull('tanggal_selesai_kontrak')
            ->get();

        foreach ($users as $user) {
            $tglSelesai = Carbon::parse($user->tanggal_selesai_kontrak)->startOfDay();
            $selisih = $hariIni->diffInDays($tglSelesai, false);

            if ($selisih == 30 || $selisih == 10) {
                if (!empty($user->email)) {
                    Mail::to($user->email)->send(new PengingatKontrakMail($user, $selisih));
                    $this->info("Email pengingat $selisih hari dikirim ke: " . $user->name);
                }
            }
        }
    }
}