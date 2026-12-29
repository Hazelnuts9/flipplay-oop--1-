<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: Media dulu, baru User (koleksi butuh media)
        $this->call([
            MediaSeeder::class,
            UserSeeder::class,
            CreatorSeeder::class,
        ]);
    }
}