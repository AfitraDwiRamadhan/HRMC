<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medicines = [
            [
                'name' => 'Paracetamol 500mg',
                'description' => 'Obat penurun demam dan penghilang rasa sakit',
                'usage' => 'Diminum 1-2 tablet setiap 4-6 jam, maksimal 4g per hari',
                'side_effects' => 'Jarang terjadi, kemungkinan: mual, alergi',
                'price' => 5000,
                'stock' => 100,
                'category' => 'Analgesik',
                'is_active' => true,
            ],
            [
                'name' => 'Amoxicillin 500mg',
                'description' => 'Antibiotik untuk infeksi bakteri',
                'usage' => 'Diminum 1 kapsul setiap 8 jam',
                'side_effects' => 'Alergi, diare, mual',
                'price' => 8000,
                'stock' => 75,
                'category' => 'Antibiotik',
                'is_active' => true,
            ],
            [
                'name' => 'Ibuprofen 400mg',
                'description' => 'Anti-inflamasi dan penghilang rasa sakit',
                'usage' => 'Diminum 1 tablet setiap 6-8 jam sesuai kebutuhan',
                'side_effects' => 'Gangguan lambung, alergi',
                'price' => 7000,
                'stock' => 120,
                'category' => 'NSAID',
                'is_active' => true,
            ],
            [
                'name' => 'Vitamin C 1000mg',
                'description' => 'Suplemen peningkat imunitas',
                'usage' => 'Diminum 1 tablet per hari',
                'side_effects' => 'Jarang, kemungkinan: diare',
                'price' => 12000,
                'stock' => 200,
                'category' => 'Suplemen',
                'is_active' => true,
            ],
            [
                'name' => 'Omeprazole 20mg',
                'description' => 'Obat untuk asam lambung',
                'usage' => 'Diminum 1 kapsul sebelum makan pagi',
                'side_effects' => 'Sakit kepala, mual, diare',
                'price' => 15000,
                'stock' => 60,
                'category' => 'Maag',
                'is_active' => true,
            ],
        ];

        foreach ($medicines as $medicine) {
            \App\Models\Medicine::create($medicine);
        }
    }
}
