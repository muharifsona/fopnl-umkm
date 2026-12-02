<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data tabel `nutrition_summaries` sesuai dump fopnl_umkm.sql.
 */
class NutritionSummarySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'product_id' => 1, 'per_serving_energy_kcal' => 1366.1, 'per_serving_protein_g' => 24.23, 'per_serving_fat_g' => 70.7, 'per_serving_saturated_fat_g' => 42.25, 'per_serving_carbs_g' => 162.19, 'per_serving_sugar_g' => 101.63, 'per_serving_sodium_mg' => 159.1, 'calculated_at' => '2025-10-10 21:50:43', 'created_at' => '2025-10-10 21:50:43', 'updated_at' => '2025-10-10 21:50:43'],
            ['id' => 8, 'product_id' => 17, 'per_serving_energy_kcal' => 418.1, 'per_serving_protein_g' => 8.7, 'per_serving_fat_g' => 3.0, 'per_serving_saturated_fat_g' => 0.86, 'per_serving_carbs_g' => 91.22, 'per_serving_sugar_g' => 42.37, 'per_serving_sodium_mg' => 27.1, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 9, 'product_id' => 18, 'per_serving_energy_kcal' => 577.2, 'per_serving_protein_g' => 3.7, 'per_serving_fat_g' => 31.65, 'per_serving_saturated_fat_g' => 14.11, 'per_serving_carbs_g' => 70.6, 'per_serving_sugar_g' => 8.15, 'per_serving_sodium_mg' => 1421.0, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 10, 'product_id' => 19, 'per_serving_energy_kcal' => 737.7, 'per_serving_protein_g' => 14.87, 'per_serving_fat_g' => 29.9, 'per_serving_saturated_fat_g' => 17.74, 'per_serving_carbs_g' => 112.65, 'per_serving_sugar_g' => 40.85, 'per_serving_sodium_mg' => 34.3, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 11, 'product_id' => 26, 'per_serving_energy_kcal' => 239.6, 'per_serving_protein_g' => 4.54, 'per_serving_fat_g' => 7.15, 'per_serving_saturated_fat_g' => 2.62, 'per_serving_carbs_g' => 44.03, 'per_serving_sugar_g' => 15.6, 'per_serving_sodium_mg' => 13.8, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 17:14:13', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 12, 'product_id' => 24, 'per_serving_energy_kcal' => 281.75, 'per_serving_protein_g' => 8.32, 'per_serving_fat_g' => 8.58, 'per_serving_saturated_fat_g' => 4.48, 'per_serving_carbs_g' => 43.65, 'per_serving_sugar_g' => 35.7, 'per_serving_sodium_mg' => 95.3, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 19:00:34', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 13, 'product_id' => 7, 'per_serving_energy_kcal' => 602.5, 'per_serving_protein_g' => 15.0, 'per_serving_fat_g' => 23.9, 'per_serving_saturated_fat_g' => 11.51, 'per_serving_carbs_g' => 82.26, 'per_serving_sugar_g' => 13.75, 'per_serving_sodium_mg' => 366.0, 'calculated_at' => '2025-10-11 22:49:42', 'created_at' => '2025-10-11 22:49:23', 'updated_at' => '2025-10-11 22:49:42'],
            ['id' => 14, 'product_id' => 28, 'per_serving_energy_kcal' => 593.6, 'per_serving_protein_g' => 51.0, 'per_serving_fat_g' => 43.75, 'per_serving_saturated_fat_g' => 19.5, 'per_serving_carbs_g' => 0.0, 'per_serving_sugar_g' => 0.0, 'per_serving_sodium_mg' => 3965.8, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 22:52:12', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 15, 'product_id' => 29, 'per_serving_energy_kcal' => 345.9, 'per_serving_protein_g' => 27.52, 'per_serving_fat_g' => 15.07, 'per_serving_saturated_fat_g' => 6.01, 'per_serving_carbs_g' => 22.2, 'per_serving_sugar_g' => 16.05, 'per_serving_sodium_mg' => 2617.6, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 22:54:20', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 16, 'product_id' => 32, 'per_serving_energy_kcal' => 1081.6, 'per_serving_protein_g' => 44.48, 'per_serving_fat_g' => 28.86, 'per_serving_saturated_fat_g' => 11.78, 'per_serving_carbs_g' => 157.08, 'per_serving_sugar_g' => 64.68, 'per_serving_sodium_mg' => 16242.0, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-11 22:54:58', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 18, 'product_id' => 34, 'per_serving_energy_kcal' => 160.0, 'per_serving_protein_g' => 1.4, 'per_serving_fat_g' => 0.3, 'per_serving_saturated_fat_g' => 0.07, 'per_serving_carbs_g' => 38.0, 'per_serving_sugar_g' => 1.7, 'per_serving_sodium_mg' => 14.0, 'calculated_at' => '2025-10-12 06:53:17', 'created_at' => '2025-10-12 06:43:11', 'updated_at' => '2025-10-12 06:53:17'],
            ['id' => 19, 'product_id' => 27, 'per_serving_energy_kcal' => 664.35, 'per_serving_protein_g' => 15.59, 'per_serving_fat_g' => 18.65, 'per_serving_saturated_fat_g' => 9.85, 'per_serving_carbs_g' => 112.06, 'per_serving_sugar_g' => 37.51, 'per_serving_sodium_mg' => 18.85, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-12 07:47:23', 'updated_at' => '2026-12-02 00:00:00'],
            ['id' => 20, 'product_id' => 35, 'per_serving_energy_kcal' => 243.6, 'per_serving_protein_g' => 27.58, 'per_serving_fat_g' => 14.08, 'per_serving_saturated_fat_g' => 3.91, 'per_serving_carbs_g' => 0.72, 'per_serving_sugar_g' => 0.08, 'per_serving_sodium_mg' => 95.8, 'calculated_at' => '2026-12-02 00:00:00', 'created_at' => '2025-10-14 21:43:02', 'updated_at' => '2026-12-02 00:00:00'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('nutrition_summaries')->insert($chunk);
        }
    }
}
