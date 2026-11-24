<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = trim((string) config('app.admin_seed_email', 'admin@zapatillas.com'));
        $adminPassword = trim((string) config('app.admin_seed_password', ''));

        $admin = User::where('email', $adminEmail)->first();

        if (! $admin) {
            if ($adminPassword === '') {
                $this->command?->warn(
                    'No se creó el administrador inicial porque ADMIN_SEED_PASSWORD no está configurada en .env.'
                );
            } else {
                $admin = User::create([
                    'name' => 'Administrador',
                    'email' => $adminEmail,
                    'password' => Hash::make($adminPassword),
                ]);

                $admin->forceFill([
                    'is_admin' => true,
                    'email_verified_at' => now(),
                ])->save();
            }
        } elseif (! $admin->is_admin) {
            $admin->forceFill([
                'is_admin' => true,
                'email_verified_at' => $admin->email_verified_at ?? now(),
            ])->save();
        }

        $this->call(TiendaSeeder::class);
    }
}
