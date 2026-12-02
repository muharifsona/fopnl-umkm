<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data tabel `users` sesuai dump fopnl_umkm.sql.
 * Semua user memakai password: password
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $rows = [
            ['id' => 1, 'name' => 'Administrator', 'email' => 'admin@fopnl.test', 'email_verified_at' => null, 'password' => $password, 'role' => 'Admin', 'remember_token' => null, 'created_at' => '2025-10-10 21:42:08', 'updated_at' => '2025-10-12 17:37:57'],
            ['id' => 2, 'name' => 'Maju Jaya Kuliner', 'email' => 'testumkm@mail.test', 'email_verified_at' => null, 'password' => $password, 'role' => 'UMKM', 'remember_token' => null, 'created_at' => '2025-10-10 21:45:42', 'updated_at' => '2025-10-10 21:46:28'],
            ['id' => 4, 'name' => 'Pempek Dos Mama Rafa', 'email' => 'mamarafa@mail.test', 'email_verified_at' => null, 'password' => $password, 'role' => 'UMKM', 'remember_token' => null, 'created_at' => '2025-10-11 14:38:55', 'updated_at' => '2025-10-11 14:38:55'],
            ['id' => 5, 'name' => 'John The Regulator', 'email' => 'johntheregulator@fopnl.test', 'email_verified_at' => null, 'password' => $password, 'role' => 'Regulator', 'remember_token' => null, 'created_at' => null, 'updated_at' => null],
        ];

        DB::table('users')->insert($rows);
    }
}
