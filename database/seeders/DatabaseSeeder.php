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
        // Akun admin demo untuk pengujian lokal (jangan gunakan password ini di produksi).
        // Nilai password dapat dioverride melalui env ADMIN_DEMO_PASSWORD di file .env lokal.
        User::updateOrCreate(
            ['email' => env('ADMIN_DEMO_EMAIL', 'admin@uin-nusantara.ac.id')],
            [
                'name' => 'Administrator UIN Nusantara',
                'email_verified_at' => now(),
                'password' => Hash::make(env('ADMIN_DEMO_PASSWORD', 'password')),
            ]
        );

        $this->call([
            ReligiousEventSeeder::class,
        ]);
    }
}
