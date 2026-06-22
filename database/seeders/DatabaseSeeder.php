<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('user')->updateOrInsert(
            ['email' => 'admin@apotek.test'],
            [
                'nama' => 'Admin Apotek',
                'password' => Hash::make('admin123'),
                'role' => 'Admin',
                'alamat' => '-',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('user')->updateOrInsert(
            ['email' => 'pasien@apotek.test'],
            [
                'nama' => 'Pasien Demo',
                'password' => Hash::make('pasien123'),
                'role' => 'Pasien',
                'alamat' => '-',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
