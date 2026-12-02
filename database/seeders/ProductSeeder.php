<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data tabel `products` sesuai dump fopnl_umkm.sql.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'user_id' => 2, 'name' => 'Brownies Cokelat Panggang', 'description' => 'Brownies lembut dengan aroma cokelat khas, tanpa bahan pengawet.', 'net_weight' => 250.0, 'serving_size' => '50 gram (±1 potong kecil)', 'status' => 'draft', 'created_at' => '2025-10-10 21:47:47', 'updated_at' => '2025-10-10 21:47:47'],
            ['id' => 7, 'user_id' => 2, 'name' => 'Nugget Pisang Keju', 'description' => 'Camilan pisang goreng renyah berlapis keju, cocok disajikan hangat.', 'net_weight' => 200.0, 'serving_size' => '40 gram (2 potong)', 'status' => 'submitted', 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 22:49:41'],
            ['id' => 8, 'user_id' => 2, 'name' => 'Donat Kentang', 'description' => 'Donat empuk berbahan dasar kentang tumbuk dan tepung terigu.', 'net_weight' => 300.0, 'serving_size' => '1 donat (60 gram)', 'status' => 'draft', 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 9, 'user_id' => 2, 'name' => 'Sambal Ikan Roa', 'description' => 'Sambal khas Manado dengan campuran ikan roa asap.', 'net_weight' => 150.0, 'serving_size' => '1 sendok makan (15 gram)', 'status' => 'draft', 'created_at' => '2025-10-11 01:29:28', 'updated_at' => '2025-10-11 01:29:28'],
            ['id' => 17, 'user_id' => 2, 'name' => 'Bolu Pisang Panggang', 'description' => 'Kue lembut berbahan dasar pisang dan tepung terigu, dipanggang tanpa bahan pengawet.', 'net_weight' => 200.0, 'serving_size' => '50 gram (±¼ kue)', 'status' => 'approved', 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 23:03:24'],
            ['id' => 18, 'user_id' => 2, 'name' => 'Keripik Singkong Balado', 'description' => 'Keripik singkong renyah dengan bumbu balado pedas manis.', 'net_weight' => 200.0, 'serving_size' => '25 gram (±1 genggam kecil)', 'status' => 'submitted', 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 19:39:41'],
            ['id' => 19, 'user_id' => 2, 'name' => 'Brownies Cokelat Lembut', 'description' => 'Brownies panggang lembut dengan rasa cokelat pekat dan aroma mentega.', 'net_weight' => 250.0, 'serving_size' => '60 gram (1 potong kecil)', 'status' => 'submitted', 'created_at' => '2025-10-11 14:59:10', 'updated_at' => '2025-10-11 19:52:15'],
            ['id' => 22, 'user_id' => 4, 'name' => 'Keripik Bayam Crispy', 'description' => 'Cemilan renyah dari daun bayam pilihan dengan balutan tepung gurih.', 'net_weight' => 100.0, 'serving_size' => '20 gram (±5 lembar)', 'status' => 'draft', 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 23, 'user_id' => 4, 'name' => 'Tahu Walik Pedas', 'description' => 'Tahu goreng terbalik khas Banyuwangi dengan isian ayam dan cabai.', 'net_weight' => 150.0, 'serving_size' => '30 gram (2 potong)', 'status' => 'draft', 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 24, 'user_id' => 4, 'name' => 'Es Kopi Gula Aren Botol', 'description' => 'Minuman kopi susu dingin dengan campuran gula aren asli.', 'net_weight' => 250.0, 'serving_size' => '250 ml (1 botol)', 'status' => 'draft', 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 25, 'user_id' => 4, 'name' => 'Tempe Orek Kering', 'description' => 'Tempe goreng kering manis gurih dengan bumbu kecap dan cabai.', 'net_weight' => 180.0, 'serving_size' => '30 gram (3 sendok makan)', 'status' => 'draft', 'created_at' => '2025-10-11 17:04:35', 'updated_at' => '2025-10-11 17:04:35'],
            ['id' => 26, 'user_id' => 4, 'name' => 'Keripik Jagung Pedas Manis', 'description' => 'Cemilan jagung goreng gurih dengan bumbu balado manis pedas.', 'net_weight' => 120.0, 'serving_size' => '25 gram (1 genggam kecil)', 'status' => 'approved', 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 23:03:16'],
            ['id' => 27, 'user_id' => 4, 'name' => 'Roti Gandum Isi Cokelat', 'description' => 'Roti lembut dari tepung gandum dengan isian cokelat pekat.', 'net_weight' => 250.0, 'serving_size' => '1 potong (50 gram)', 'status' => 'approved', 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-12 07:50:21'],
            ['id' => 28, 'user_id' => 4, 'name' => 'Kerupuk Kulit Sapi', 'description' => 'Kerupuk gurih dan renyah dari kulit sapi pilihan.', 'net_weight' => 200.0, 'serving_size' => '20 gram (5 potong kecil)', 'status' => 'approved', 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 23:03:07'],
            ['id' => 29, 'user_id' => 4, 'name' => 'Dendeng Sapi Manis', 'description' => 'Daging sapi iris tipis dimasak dengan bumbu kecap dan gula merah.', 'net_weight' => 150.0, 'serving_size' => '25 gram (3 potong)', 'status' => 'approved', 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 23:03:00'],
            ['id' => 30, 'user_id' => 4, 'name' => 'Abon Ayam Pedas', 'description' => 'Abon ayam pedas gurih dengan tekstur halus dan kering.', 'net_weight' => 100.0, 'serving_size' => '15 gram (1 sendok makan)', 'status' => 'draft', 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 31, 'user_id' => 4, 'name' => 'Mie Kering Sayur', 'description' => 'Mie kering buatan tangan dari tepung terigu dan ekstrak sayur.', 'net_weight' => 300.0, 'serving_size' => '75 gram (1 porsi)', 'status' => 'draft', 'created_at' => '2025-10-11 17:04:36', 'updated_at' => '2025-10-11 17:04:36'],
            ['id' => 32, 'user_id' => 4, 'name' => 'tes', 'description' => 'tes', 'net_weight' => 100.0, 'serving_size' => '20', 'status' => 'rejected', 'created_at' => '2025-10-11 22:54:39', 'updated_at' => '2025-10-11 23:02:51'],
            ['id' => 34, 'user_id' => 4, 'name' => 'tes lagi', 'description' => 'tes lagi', 'net_weight' => 100.0, 'serving_size' => '20', 'status' => 'rejected', 'created_at' => '2025-10-12 06:08:25', 'updated_at' => '2025-10-12 06:54:22'],
            ['id' => 35, 'user_id' => 2, 'name' => 'Nuget', 'description' => 'Tes Nuget', 'net_weight' => 200.0, 'serving_size' => '20 gram per sajian / porsi', 'status' => 'approved', 'created_at' => '2025-10-14 21:41:55', 'updated_at' => '2025-10-14 22:03:11'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('products')->insert($chunk);
        }
    }
}
