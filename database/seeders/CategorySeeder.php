<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Daging Beku',
            'Seafood Beku',
            'Sayuran Beku',
            'Makanan Siap Saji',
            'Nugget & Sosis',
            'Dimsum & Bakpao',
            'Es Krim & Dessert',
            'Minuman Beku',
        ];

        foreach ($categories as $name) {
            \App\Models\Category::firstOrCreate(['name' => $name]);
        }
    }
}
