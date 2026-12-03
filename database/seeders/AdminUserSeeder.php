<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = trim((string) config('admin.email'));
        $name = trim((string) config('admin.name', 'Administrador'));
        $password = (string) config('admin.password');

        if ($email === '' || $password === '') {
            throw new RuntimeException(
                'ADMIN_EMAIL y ADMIN_PASSWORD deben estar configurados en .env antes de ejecutar AdminUserSeeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name !== '' ? $name : 'Administrador',
                'password' => Hash::make($password),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
