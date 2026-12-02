<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data tabel `users` sesuai dump fopnl_umkm.sql.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Administrator', 'email' => 'admin@fopnl.test', 'email_verified_at' => null, 'password' => '$2y$12$xh9pk3b8D0tak/ofcchAY.h.Pv4yNu9e43x8t6kmLdzHI6u1m3B9a', 'role' => 'Admin', 'remember_token' => null, 'created_at' => '2025-10-10 21:42:08', 'updated_at' => '2025-10-12 17:37:57'],
            ['id' => 2, 'name' => 'Maju Jaya Kuliner', 'email' => 'testumkm@mail.test', 'email_verified_at' => null, 'password' => '$2y$12$ub0uiEstNbcmv7/1PF0c5u7VgpJjNj9ECEznQU5pgQCeTbXVC42Xq', 'role' => 'UMKM', 'remember_token' => null, 'created_at' => '2025-10-10 21:45:42', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 4, 'name' => 'Pempek Dos Mama Rafa', 'email' => 'mamarafa@mail.test', 'email_verified_at' => null, 'password' => '$2y$12$K6H8OS/.OSlEP1NYzvotAOura4fm6ACFoWW4uxM22ZGyqSvLPVv32', 'role' => 'UMKM', 'remember_token' => null, 'created_at' => '2025-10-11 14:38:55', 'updated_at' => '2025-10-11 14:38:55'],
            ['id' => 5, 'name' => 'John The Regulator', 'email' => 'johntheregulator@fopnl.test', 'email_verified_at' => null, 'password' => '$2y$12$xh9pk3b8D0tak/ofcchAY.h.Pv4yNu9e43x8t6kmLdzHI6u1m3B9a', 'role' => 'Regulator', 'remember_token' => null, 'created_at' => null, 'updated_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('users')->insert($chunk);
        }
    }
}
