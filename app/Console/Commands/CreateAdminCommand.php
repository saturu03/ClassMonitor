<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'classmonitor:create-admin
                            {--name= : Nama lengkap administrator}
                            {--email= : Alamat email administrator}
                            {--password= : Kata sandi (kosongkan untuk diminta secara interaktif)}';

    protected $description = 'Membuat atau memperbarui akun administrator ClassMonitor';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama lengkap');
        $email = $this->option('email') ?: $this->ask('Alamat email');
        $password = $this->option('password') ?: $this->secret('Kata sandi (minimal 8 karakter)');

        $validator = Validator::make(
            compact('name', 'email', 'password'),
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255'],
                'password' => ['required', 'string', Password::min(8)],
            ],
            [],
            [
                'name' => 'nama',
                'email' => 'email',
                'password' => 'kata sandi',
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user !== null && ! $this->confirm("Akun {$email} sudah ada. Jadikan administrator?", true)) {
            $this->warn('Dibatalkan. Tidak ada perubahan.');

            return self::FAILURE;
        }

        $user ??= new User;
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => UserRole::Admin,
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'remember_token' => Str::random(10),
        ])->save();

        $this->info("Administrator {$user->email} siap digunakan.");

        return self::SUCCESS;
    }
}
