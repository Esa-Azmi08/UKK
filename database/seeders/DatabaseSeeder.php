<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Buku;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'email'    => 'admin@perpustakaan.com',
            'password' => bcrypt('admin123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Username',
            'username' => 'user',
            'email'    => 'user@perpustakaan.com',
            'password' => bcrypt('user123'),
            'role'     => 'user',
        ]);


        $bukus = [
            ['judul' => 'Laskar Pelangi',  'penulis' => 'Andrea Hirata',        'penerbit' => 'Bentang Pustaka',           'tahun' => 2005, 'stok' => 5],
            ['judul' => 'Bumi Manusia',     'penulis' => 'Pramoedya Ananta Toer','penerbit' => 'Hasta Mitra',               'tahun' => 1980, 'stok' => 3],
            ['judul' => 'Filosofi Teras',   'penulis' => 'Henry Manampiring',    'penerbit' => 'Kompas',                    'tahun' => 2018, 'stok' => 7],
            ['judul' => 'Atomic Habits',    'penulis' => 'James Clear',          'penerbit' => 'Gramedia',                  'tahun' => 2019, 'stok' => 4],
            ['judul' => 'Sapiens',          'penulis' => 'Yuval Noah Harari',    'penerbit' => 'Kepustakaan Populer Gramedia','tahun' => 2011, 'stok' => 2],
        ];

        foreach ($bukus as $b) {
            Buku::create($b);
        }
    }
}
