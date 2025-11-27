<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kangkung Segar',
                'description' => 'Sayuran daun hijau kaya serat, cocok untuk tumisan dan sayur bening.',
                'price' => 8000,
            ],
            [
                'name' => 'Bayam Organik',
                'description' => 'Bayam segar dari kebun lokal tanpa pestisida.',
                'price' => 9000,
            ],
            [
                'name' => 'Sawi Hijau',
                'description' => 'Cocok untuk mie ayam dan capcay, tekstur renyah dan rasa gurih alami.',
                'price' => 7500,
            ],
            [
                'name' => 'Selada Keriting',
                'description' => 'Selada hijau segar untuk salad, burger, atau hiasan piring.',
                'price' => 12000,
            ],
            [
                'name' => 'Pakcoy Fresh',
                'description' => 'Sayur daun renyah dan segar, populer di masakan oriental.',
                'price' => 10000,
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
