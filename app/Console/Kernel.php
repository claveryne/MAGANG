<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Mail\StatusPinjamanChangedMail;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    // Reminder email H-1 dari tanggal batas setiap pukul 13:00 WIB
    protected function schedule(Schedule $schedule)
    {
        Log::info('🕒 Scheduler Laravel aktif: ' . now());
        
        $schedule->call(function () {
            try {
                Log::info('🔥 closure schedule dipanggil — ' . now());
                $tomorrow = now()->addDay()->toDateString();

                $peminjamans = \App\Models\Peminjaman::whereDate('tgl_batas', $tomorrow)
                    ->where('status_peminjaman', 'Disetujui')
                    ->with(['karyawan.user', 'aset'])
                    ->get();

                Log::info('Total peminjaman ditemukan: ' . $peminjamans->count());

                foreach ($peminjamans as $peminjaman) {
                    $user = $peminjaman->karyawan->user ?? null;
                    if ($user && $user->email) {
                        $subject = 'Pengingat Pengembalian Aset';
                        // $message = "Halo {$peminjaman->karyawan->nama_karyawan}, besok ({$peminjaman->tgl_batas}) kamu harus mengembalikan aset: {$peminjaman->aset->nama_aset}.";

                        $message = "Halo {$peminjaman->karyawan->nama_karyawan}! Jangan lupa aset {$peminjaman->aset->nama_aset} harus dikembalikan besok " 
                                . Carbon::parse($peminjaman->tgl_batas)->translatedFormat('l, d F Y') 
                                . " yaa~";

                        \Mail::to($user->email)->send(
                            new \App\Mail\StatusPinjamanChangedMail($subject, $message)
                        );
                        Log::info("📧 Email pengingat dikirim ke {$user->email}");
                    }
                }
            } catch (\Throwable $e) {
                Log::error('🔥 ERROR di closure schedule: ' . $e->getMessage());
            }
        })->dailyAt('13:00');

    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
