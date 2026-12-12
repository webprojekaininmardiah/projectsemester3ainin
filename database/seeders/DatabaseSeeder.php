<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profil;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@woodley.com'],
            [
                'name' => 'Admin Woodley',
                'password' => Hash::make('admin123'),
            ]
        );

        Profil::firstOrCreate(
            ['nama_perusahaan' => 'Woodley Wash'],
            [
                'deskripsi' => 'Woodley Wash adalah penyedia jasa laundry yang berfokus pada kualitas kebersihan, keamanan serat kain, dan kepuasan pelanggan.',
                'alamat' => 'Jl. Raya Cipondoh No. 88, Tangerang',
                'telepon' => '0812-3456-7890',
                'jam_buka' => 'Setiap Hari Senin - Sabtu (08.00 - 21.00 WIB)',
            ]
        );

        $this->call(LayananSeeder::class);
    }
}