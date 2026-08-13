<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun staf/admin perpustakaan.
        // Publik tidak bisa mendaftar sendiri (route /register dimatikan di
        // routes/web.php), jadi akun ini adalah satu-satunya cara masuk ke
        // Dashboard untuk kelola data buku & peminjaman.
        //
        // Ganti email & password di bawah ini sebelum deploy sungguhan.
        User::firstOrCreate(
            ['email' => 'admin@kejati-jateng.go.id'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => Hash::make('perpuskejati2026'),
            ]
        );
    }
}
