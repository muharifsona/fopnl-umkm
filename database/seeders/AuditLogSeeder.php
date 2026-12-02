<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data tabel `audit_logs` sesuai dump fopnl_umkm.sql.
 */
class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'entity' => 'products', 'entity_id' => 34, 'action' => 'store', 'performed_by' => 4, 'details' => 'Menambahkan produk baru: tes lagi', 'created_at' => '2025-10-12 06:08:25'],
            ['id' => 2, 'entity' => 'products', 'entity_id' => 33, 'action' => 'destroy', 'performed_by' => 4, 'details' => 'Menghapus produk: tes lagi', 'created_at' => '2025-10-12 06:08:31'],
            ['id' => 3, 'entity' => 'product_ingredients', 'entity_id' => 127, 'action' => 'create', 'performed_by' => 4, 'details' => 'Menambahkan bahan "Cabai Merah" (200.0 g) ke produk "tes lagi"', 'created_at' => '2025-10-12 06:39:06'],
            ['id' => 4, 'entity' => 'product_ingredients', 'entity_id' => 127, 'action' => 'delete', 'performed_by' => 4, 'details' => 'Menghapus bahan "Cabai Merah" (200.0 g) dari produk "tes lagi"', 'created_at' => '2025-10-12 06:41:17'],
            ['id' => 5, 'entity' => 'product_ingredients', 'entity_id' => 128, 'action' => 'create', 'performed_by' => 4, 'details' => 'Menambahkan bahan "Singkong" (100.0 g) ke produk "tes lagi"', 'created_at' => '2025-10-12 06:43:11'],
            ['id' => 6, 'entity' => 'validation_requests', 'entity_id' => 9, 'action' => 'submit', 'performed_by' => 4, 'details' => 'Produk "tes lagi" diajukan untuk validasi oleh pengguna "Pempek Dos Mama Rafa"', 'created_at' => '2025-10-12 06:53:17'],
            ['id' => 7, 'entity' => 'validation_requests', 'entity_id' => 9, 'action' => 'reject', 'performed_by' => 1, 'details' => 'Admin "Admin FOPNL" menolak produk "tes lagi" (status sebelumnya: submitted). Catatan: OK Mantap', 'created_at' => '2025-10-12 06:54:22'],
            ['id' => 8, 'entity' => 'validation_requests', 'entity_id' => 9, 'action' => 'reject', 'performed_by' => 1, 'details' => 'Admin "Admin FOPNL" menolak produk "tes lagi" (status sebelumnya: rejected). Catatan: No Good', 'created_at' => '2025-10-12 06:54:33'],
            ['id' => 9, 'entity' => 'validation_requests', 'entity_id' => 10, 'action' => 'submit', 'performed_by' => 4, 'details' => 'Produk "Roti Gandum Isi Cokelat" diajukan untuk validasi oleh pengguna "Pempek Dos Mama Rafa"', 'created_at' => '2025-10-12 07:47:25'],
            ['id' => 10, 'entity' => 'validation_requests', 'entity_id' => 10, 'action' => 'approve', 'performed_by' => 5, 'details' => 'Admin "John The Regulator" menyetujui produk "Roti Gandum Isi Cokelat" (status sebelumnya: submitted). Catatan: Ok', 'created_at' => '2025-10-12 07:50:21'],
            ['id' => 11, 'entity' => 'products', 'entity_id' => 35, 'action' => 'store', 'performed_by' => 2, 'details' => 'Menambahkan produk baru: Nuget', 'created_at' => '2025-10-14 21:41:55'],
            ['id' => 12, 'entity' => 'products', 'entity_id' => 35, 'action' => 'update', 'performed_by' => 2, 'details' => 'Mengedit produk: Nuget', 'created_at' => '2025-10-14 21:42:10'],
            ['id' => 13, 'entity' => 'product_ingredients', 'entity_id' => 129, 'action' => 'create', 'performed_by' => 2, 'details' => 'Menambahkan bahan "Daging Ayam Suwir" (100.0 g) ke produk "Nuget"', 'created_at' => '2025-10-14 21:43:02'],
            ['id' => 14, 'entity' => 'product_ingredients', 'entity_id' => 130, 'action' => 'create', 'performed_by' => 2, 'details' => 'Menambahkan bahan "Daun Bayam" (20.0 g) ke produk "Nuget"', 'created_at' => '2025-10-14 21:43:11'],
            ['id' => 15, 'entity' => 'validation_requests', 'entity_id' => 11, 'action' => 'submit', 'performed_by' => 2, 'details' => 'Produk "Nuget" diajukan untuk validasi oleh pengguna "Maju Jaya Kuliner"', 'created_at' => '2025-10-14 21:44:05'],
            ['id' => 16, 'entity' => 'validation_requests', 'entity_id' => 11, 'action' => 'approve', 'performed_by' => 5, 'details' => 'Admin "John The Regulator" menyetujui produk "Nuget" (status sebelumnya: submitted). Catatan: ok', 'created_at' => '2025-10-14 22:03:11'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('audit_logs')->insert($chunk);
        }
    }
}
