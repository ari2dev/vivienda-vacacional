<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::whereIn('email', ['admin@villaconvistas.es', 'ariadnayselena23@gmail.com'])->first();

        User::updateOrCreate(
            ['id' => $admin?->id ?? 0],
            [
                'name' => 'Administrador Villa',
                'email' => 'ariadnayselena23@gmail.com',
                'password' => 'VillaVista2026!',
                'email_verified_at' => now(),
            ],
        );
    }
}
