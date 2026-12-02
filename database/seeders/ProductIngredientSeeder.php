<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data tabel `product_ingredients` sesuai dump fopnl_umkm.sql.
 */
class ProductIngredientSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'product_id' => 1, 'ingredient_id' => 1, 'quantity_g' => 80.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 2, 'product_id' => 1, 'ingredient_id' => 3, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 3, 'product_id' => 1, 'ingredient_id' => 15, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 4, 'product_id' => 1, 'ingredient_id' => 4, 'quantity_g' => 120.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 5, 'product_id' => 1, 'ingredient_id' => 5, 'quantity_g' => 70.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 32, 'product_id' => 7, 'ingredient_id' => 2, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 33, 'product_id' => 7, 'ingredient_id' => 1, 'quantity_g' => 50.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 34, 'product_id' => 7, 'ingredient_id' => 16, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 35, 'product_id' => 7, 'ingredient_id' => 17, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 36, 'product_id' => 7, 'ingredient_id' => 18, 'quantity_g' => 15.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 37, 'product_id' => 8, 'ingredient_id' => 19, 'quantity_g' => 150.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 38, 'product_id' => 8, 'ingredient_id' => 1, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 39, 'product_id' => 8, 'ingredient_id' => 3, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 40, 'product_id' => 8, 'ingredient_id' => 20, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 41, 'product_id' => 8, 'ingredient_id' => 5, 'quantity_g' => 15.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 42, 'product_id' => 8, 'ingredient_id' => 4, 'quantity_g' => 60.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 43, 'product_id' => 9, 'ingredient_id' => 21, 'quantity_g' => 50.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 44, 'product_id' => 9, 'ingredient_id' => 22, 'quantity_g' => 40.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 45, 'product_id' => 9, 'ingredient_id' => 23, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 46, 'product_id' => 9, 'ingredient_id' => 18, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 47, 'product_id' => 9, 'ingredient_id' => 7, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 65, 'product_id' => 17, 'ingredient_id' => 32, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 66, 'product_id' => 17, 'ingredient_id' => 1, 'quantity_g' => 50.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 67, 'product_id' => 17, 'ingredient_id' => 33, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 68, 'product_id' => 17, 'ingredient_id' => 34, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 69, 'product_id' => 18, 'ingredient_id' => 24, 'quantity_g' => 150.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 70, 'product_id' => 18, 'ingredient_id' => 18, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 71, 'product_id' => 18, 'ingredient_id' => 35, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 72, 'product_id' => 19, 'ingredient_id' => 1, 'quantity_g' => 80.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 73, 'product_id' => 19, 'ingredient_id' => 15, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 74, 'product_id' => 19, 'ingredient_id' => 33, 'quantity_g' => 40.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 75, 'product_id' => 19, 'ingredient_id' => 5, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 76, 'product_id' => 19, 'ingredient_id' => 34, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 14:59:10'],
            ['id' => 78, 'product_id' => 22, 'ingredient_id' => 36, 'quantity_g' => 50.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 79, 'product_id' => 22, 'ingredient_id' => 1, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 80, 'product_id' => 22, 'ingredient_id' => 37, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 81, 'product_id' => 22, 'ingredient_id' => 38, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 82, 'product_id' => 22, 'ingredient_id' => 18, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 83, 'product_id' => 23, 'ingredient_id' => 39, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 84, 'product_id' => 23, 'ingredient_id' => 40, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 85, 'product_id' => 23, 'ingredient_id' => 22, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 86, 'product_id' => 23, 'ingredient_id' => 38, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 87, 'product_id' => 23, 'ingredient_id' => 18, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 88, 'product_id' => 24, 'ingredient_id' => 41, 'quantity_g' => 15.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 89, 'product_id' => 24, 'ingredient_id' => 42, 'quantity_g' => 200.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 90, 'product_id' => 24, 'ingredient_id' => 43, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 91, 'product_id' => 24, 'ingredient_id' => 44, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 92, 'product_id' => 25, 'ingredient_id' => 45, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 93, 'product_id' => 25, 'ingredient_id' => 46, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 94, 'product_id' => 25, 'ingredient_id' => 22, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 95, 'product_id' => 25, 'ingredient_id' => 23, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 96, 'product_id' => 25, 'ingredient_id' => 47, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 97, 'product_id' => 25, 'ingredient_id' => 18, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 98, 'product_id' => 26, 'ingredient_id' => 48, 'quantity_g' => 80.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 99, 'product_id' => 26, 'ingredient_id' => 37, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 100, 'product_id' => 26, 'ingredient_id' => 3, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 101, 'product_id' => 26, 'ingredient_id' => 49, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 102, 'product_id' => 26, 'ingredient_id' => 18, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 103, 'product_id' => 27, 'ingredient_id' => 50, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 104, 'product_id' => 27, 'ingredient_id' => 51, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 105, 'product_id' => 27, 'ingredient_id' => 3, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 106, 'product_id' => 27, 'ingredient_id' => 20, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 107, 'product_id' => 27, 'ingredient_id' => 5, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 108, 'product_id' => 28, 'ingredient_id' => 52, 'quantity_g' => 150.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 109, 'product_id' => 28, 'ingredient_id' => 7, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 110, 'product_id' => 28, 'ingredient_id' => 18, 'quantity_g' => 40.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 111, 'product_id' => 29, 'ingredient_id' => 53, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 112, 'product_id' => 29, 'ingredient_id' => 46, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 113, 'product_id' => 29, 'ingredient_id' => 47, 'quantity_g' => 15.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 114, 'product_id' => 29, 'ingredient_id' => 38, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 115, 'product_id' => 29, 'ingredient_id' => 7, 'quantity_g' => 5.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 116, 'product_id' => 30, 'ingredient_id' => 40, 'quantity_g' => 70.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 117, 'product_id' => 30, 'ingredient_id' => 22, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 118, 'product_id' => 30, 'ingredient_id' => 23, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 119, 'product_id' => 30, 'ingredient_id' => 18, 'quantity_g' => 10.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 120, 'product_id' => 31, 'ingredient_id' => 1, 'quantity_g' => 200.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 121, 'product_id' => 31, 'ingredient_id' => 54, 'quantity_g' => 50.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 122, 'product_id' => 31, 'ingredient_id' => 55, 'quantity_g' => 30.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 123, 'product_id' => 31, 'ingredient_id' => 4, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 124, 'product_id' => 32, 'ingredient_id' => 44, 'quantity_g' => 23.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 22:54:58', 'updated_at' => '2025-10-11 22:54:58'],
            ['id' => 125, 'product_id' => 32, 'ingredient_id' => 35, 'quantity_g' => 231.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 22:55:05', 'updated_at' => '2025-10-11 22:55:05'],
            ['id' => 126, 'product_id' => 32, 'ingredient_id' => 53, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-11 22:59:55', 'updated_at' => '2025-10-11 22:59:55'],
            ['id' => 128, 'product_id' => 34, 'ingredient_id' => 24, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-12 06:43:11', 'updated_at' => '2025-10-12 06:43:11'],
            ['id' => 129, 'product_id' => 35, 'ingredient_id' => 40, 'quantity_g' => 100.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-14 21:43:02', 'updated_at' => '2025-10-14 21:43:02'],
            ['id' => 130, 'product_id' => 35, 'ingredient_id' => 36, 'quantity_g' => 20.0, 'order_index' => 0, 'notes' => null, 'created_at' => '2025-10-14 21:43:11', 'updated_at' => '2025-10-14 21:43:11'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('product_ingredients')->insert($chunk);
        }
    }
}
