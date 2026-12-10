<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TestMailCommand extends Command
{
    protected $signature = 'mail:test
                            {email : Alamat email tujuan untuk menerima email tes}';

    protected $description = 'Mengirim email tes untuk memverifikasi konfigurasi SMTP yang aktif';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $mailer = config('mail.default');
        $from = config('mail.from.address');

        $this->info("Mailer aktif: {$mailer}");
        $this->info("Pengirim     : {$from}");
        $this->info("Tujuan       : {$email}");
        $this->newLine();

        try {
            Mail::raw(
                'Ini email tes dari '.config('app.name').' pada '.now()->format('d M Y H:i:s')
                .'. Jika kamu menerima email ini, konfigurasi SMTP sudah benar.',
                fn ($message) => $message->to($email)->subject('Tes Email '.config('app.name')),
            );
        } catch (Throwable $e) {
            $this->error('Gagal mengirim email.');
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info('Email tes berhasil dikirim. Cek inbox (dan folder spam) penerima.');

        return self::SUCCESS;
    }
}
