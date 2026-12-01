<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ruang;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Ruang::create(['nama' => 'Ruang Meeting A', 'kapasitas' => 10, 'harga_per_jam' => 100000, 'fasilitas' => json_encode(['Proyektor', 'AC'])]);
        Ruang::create(['nama' => 'Ruang Diskusi B', 'kapasitas' => 5, 'harga_per_jam' => 50000, 'fasilitas' => json_encode(['AC', 'Whiteboard'])]);
        Ruang::create(['nama' => 'Auditorium C', 'kapasitas' => 50, 'harga_per_jam' => 500000, 'fasilitas' => json_encode(['Proyektor', 'AC', 'Sound System'])]);
    }
}
