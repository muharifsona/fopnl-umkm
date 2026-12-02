<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database sesuai isi fopnl_umkm.sql.
     * Urutan penting karena foreign key.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            IngredientSeeder::class,
            IngredientNutritionSeeder::class,
            ProductSeeder::class,
            ProductIngredientSeeder::class,
            NutritionSummarySeeder::class,
            ValidationRequestSeeder::class,
            AuditLogSeeder::class,
        ]);

        // Opsional: 50 produk dummy kuliner lokal (data/product2_seeder_kuliner_lokal_50_saturated.json)
        // $this->call(Product2Seeder::class);
    }
}
