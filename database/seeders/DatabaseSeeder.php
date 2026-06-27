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
        $this->call([
            MedicineSeeder::class,
        ]);

        // Create sample users
        User::create([
            'username' => 'dokter_rp',
            'password' => bcrypt('password123'),
            'role' => 'tenaga_medis',
            'pangkat' => 'Dokter Spesialis',
        ]);

        User::create([
            'username' => 'apoteker_rp',
            'password' => bcrypt('password123'),
            'role' => 'apoteker',
            'pangkat' => 'Apoteker',
        ]);

        User::create([
            'username' => 'petinggi_rp',
            'password' => bcrypt('password123'),
            'role' => 'petinggi',
            'pangkat' => 'Kepala Rumah Sakit',
        ]);
    }
}
