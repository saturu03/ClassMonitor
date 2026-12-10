<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@event.com']);
        $admin->name = 'Administrator';
        $admin->password = Hash::make('password');
        $admin->role = UserRole::Admin;
        $admin->email_verified_at = now();
        $admin->save();

        $petugas = User::query()->firstOrNew(['email' => 'petugas@event.com']);
        $petugas->name = 'Petugas';
        $petugas->password = Hash::make('password');
        $petugas->role = UserRole::Petugas;
        $petugas->email_verified_at = now();
        $petugas->save();
    }
}
