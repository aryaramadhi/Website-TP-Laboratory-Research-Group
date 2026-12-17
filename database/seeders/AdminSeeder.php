<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')->updateOrInsert(
            ['admin_id' => 1],
            [
                'email'        => 'admin@tplab.com',
                'password'     => Hash::make('password123'),
                'nama_lengkap' => 'Administrator Utama',
                'peran'        => 'Admin',
                'status_akses' => 1,
                'last_login'   => null,
                'created_at'   => '2026-11-06 18:38:53',
                'updated_at'   => '2026-12-02 15:49:05',
            ]
        );
    }
}
