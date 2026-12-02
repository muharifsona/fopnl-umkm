<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data tabel `ingredients` sesuai dump fopnl_umkm.sql.
 */
class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Tepung Terigu', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:01', 'updated_at' => '2025-10-10 21:46:01'],
            ['id' => 2, 'name' => 'Pisang Ambon', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:01', 'updated_at' => '2025-10-10 21:46:01'],
            ['id' => 3, 'name' => 'Gula Pasir', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:01', 'updated_at' => '2025-10-10 21:46:01'],
            ['id' => 4, 'name' => 'Telur Ayam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:01', 'updated_at' => '2025-10-10 21:46:01'],
            ['id' => 5, 'name' => 'Mentega', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:01', 'updated_at' => '2025-10-10 21:46:01'],
            ['id' => 6, 'name' => 'Baking Powder', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:01', 'updated_at' => '2025-10-10 21:46:01'],
            ['id' => 7, 'name' => 'Garam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:01', 'updated_at' => '2025-10-10 21:46:01'],
            ['id' => 8, 'name' => 'Tepung Terigu', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:28', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 9, 'name' => 'Pisang Ambon', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:28', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 10, 'name' => 'Gula Pasir', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:28', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 11, 'name' => 'Telur Ayam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:28', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 12, 'name' => 'Mentega', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:28', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 13, 'name' => 'Baking Powder', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:28', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 14, 'name' => 'Garam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:46:28', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 15, 'name' => 'Cokelat Bubuk', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 16, 'name' => 'Tepung Panir', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 17, 'name' => 'Keju Parut', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 18, 'name' => 'Minyak Goreng', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 19, 'name' => 'Kentang Rebus', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 20, 'name' => 'Ragi Instan', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 21, 'name' => 'Ikan Roa Asap', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 22, 'name' => 'Cabai Merah', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 23, 'name' => 'Bawang Merah', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 24, 'name' => 'Singkong', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 25, 'name' => 'Tepung Terigu', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 26, 'name' => 'Pisang Ambon', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 27, 'name' => 'Gula Pasir', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 28, 'name' => 'Telur Ayam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 29, 'name' => 'Mentega', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 30, 'name' => 'Baking Powder', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 31, 'name' => 'Garam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 32, 'name' => 'Pisang', 'default_measure' => null, 'notes' => null, 'created_at' => '2025-10-11 14:53:26', 'updated_at' => '2025-10-11 14:53:26'],
            ['id' => 33, 'name' => 'Gula', 'default_measure' => null, 'notes' => null, 'created_at' => '2025-10-11 14:55:34', 'updated_at' => '2025-10-11 14:55:34'],
            ['id' => 34, 'name' => 'Telur', 'default_measure' => null, 'notes' => null, 'created_at' => '2025-10-11 14:55:34', 'updated_at' => '2025-10-11 14:55:34'],
            ['id' => 35, 'name' => 'Bumbu Balado', 'default_measure' => null, 'notes' => null, 'created_at' => '2025-10-11 14:55:34', 'updated_at' => '2025-10-11 14:55:34'],
            ['id' => 36, 'name' => 'Daun Bayam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 16:59:15', 'updated_at' => '2025-10-11 16:59:15'],
            ['id' => 37, 'name' => 'Tepung Beras', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 38, 'name' => 'Bawang Putih', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 39, 'name' => 'Tahu Putih', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 40, 'name' => 'Daging Ayam Suwir', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 41, 'name' => 'Kopi Bubuk Robusta', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 42, 'name' => 'Susu Cair', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 43, 'name' => 'Gula Aren', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 44, 'name' => 'Air', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 45, 'name' => 'Tempe', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 46, 'name' => 'Kecap Manis', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 47, 'name' => 'Gula Merah', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 48, 'name' => 'Jagung Pipil', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 49, 'name' => 'Cabai Bubuk', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 50, 'name' => 'Tepung Gandum', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 51, 'name' => 'Cokelat Pasta', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 52, 'name' => 'Kulit Sapi', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 53, 'name' => 'Daging Sapi', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 54, 'name' => 'Ekstrak Bayam', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 55, 'name' => 'Ekstrak Wortel', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 57, 'name' => 'Tepung Maizena', 'default_measure' => 'g', 'notes' => null, 'created_at' => '2025-10-14 21:52:38', 'updated_at' => '2025-10-14 21:52:38'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('ingredients')->insert($chunk);
        }
    }
}
