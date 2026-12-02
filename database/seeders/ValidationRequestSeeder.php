<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data tabel `validation_requests` sesuai dump fopnl_umkm.sql.
 */
class ValidationRequestSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'product_id' => 17, 'submitted_by' => 2, 'assigned_admin' => 1, 'status' => 'approved', 'notes' => 'Enak skali', 'submitted_at' => '2025-10-11 19:37:47', 'reviewed_at' => '2025-10-11 23:03:24', 'created_at' => '2025-10-11 19:37:47', 'updated_at' => '2025-10-11 23:03:24'],
            ['id' => 2, 'product_id' => 18, 'submitted_by' => 2, 'assigned_admin' => null, 'status' => 'submitted', 'notes' => null, 'submitted_at' => '2025-10-11 19:39:41', 'reviewed_at' => null, 'created_at' => '2025-10-11 19:39:41', 'updated_at' => '2025-10-11 19:39:41'],
            ['id' => 3, 'product_id' => 19, 'submitted_by' => 2, 'assigned_admin' => null, 'status' => 'submitted', 'notes' => null, 'submitted_at' => '2025-10-11 19:52:15', 'reviewed_at' => null, 'created_at' => '2025-10-11 19:52:15', 'updated_at' => '2025-10-11 19:52:15'],
            ['id' => 4, 'product_id' => 7, 'submitted_by' => 2, 'assigned_admin' => null, 'status' => 'submitted', 'notes' => null, 'submitted_at' => '2025-10-11 22:49:41', 'reviewed_at' => null, 'created_at' => '2025-10-11 22:49:41', 'updated_at' => '2025-10-11 22:49:41'],
            ['id' => 5, 'product_id' => 26, 'submitted_by' => 4, 'assigned_admin' => 1, 'status' => 'approved', 'notes' => 'Gas kan', 'submitted_at' => '2025-10-11 22:52:04', 'reviewed_at' => '2025-10-11 23:03:15', 'created_at' => '2025-10-11 22:52:04', 'updated_at' => '2025-10-11 23:03:15'],
            ['id' => 6, 'product_id' => 28, 'submitted_by' => 4, 'assigned_admin' => 1, 'status' => 'approved', 'notes' => 'Mantap', 'submitted_at' => '2025-10-11 22:54:03', 'reviewed_at' => '2025-10-11 23:03:07', 'created_at' => '2025-10-11 22:54:03', 'updated_at' => '2025-10-11 23:03:07'],
            ['id' => 7, 'product_id' => 29, 'submitted_by' => 4, 'assigned_admin' => 1, 'status' => 'approved', 'notes' => 'OK', 'submitted_at' => '2025-10-11 22:54:22', 'reviewed_at' => '2025-10-11 23:03:00', 'created_at' => '2025-10-11 22:54:22', 'updated_at' => '2025-10-11 23:03:00'],
            ['id' => 8, 'product_id' => 32, 'submitted_by' => 4, 'assigned_admin' => 1, 'status' => 'rejected', 'notes' => 'Tes saja', 'submitted_at' => '2025-10-11 23:00:12', 'reviewed_at' => '2025-10-11 23:02:51', 'created_at' => '2025-10-11 23:00:12', 'updated_at' => '2025-10-11 23:02:51'],
            ['id' => 9, 'product_id' => 34, 'submitted_by' => 4, 'assigned_admin' => 1, 'status' => 'rejected', 'notes' => 'No Good', 'submitted_at' => '2025-10-12 06:53:17', 'reviewed_at' => '2025-10-12 06:54:33', 'created_at' => '2025-10-12 06:53:17', 'updated_at' => '2025-10-12 06:54:33'],
            ['id' => 10, 'product_id' => 27, 'submitted_by' => 4, 'assigned_admin' => 5, 'status' => 'approved', 'notes' => 'Ok', 'submitted_at' => '2025-10-12 07:47:25', 'reviewed_at' => '2025-10-12 07:50:21', 'created_at' => '2025-10-12 07:47:25', 'updated_at' => '2025-10-12 07:50:21'],
            ['id' => 11, 'product_id' => 35, 'submitted_by' => 2, 'assigned_admin' => 5, 'status' => 'approved', 'notes' => 'ok', 'submitted_at' => '2025-10-14 21:44:05', 'reviewed_at' => '2025-10-14 22:03:11', 'created_at' => '2025-10-14 21:44:05', 'updated_at' => '2025-10-14 22:03:11'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('validation_requests')->insert($chunk);
        }
    }
}
