<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // password otomatis di-hash oleh cast 'hashed' di model User
        $alice = User::firstOrCreate(
            ['email' => 'alice@flipplay.test'],
            ['name' => 'Alice', 'password' => 'password']
        );

        User::firstOrCreate(
            ['email' => 'budi@flipplay.test'],
            ['name' => 'Budi', 'password' => 'password']
        );

        // Koleksi awal Alice (sama seperti demo.php versi OOP)
        $ids = Media::whereIn('title', [
            'Cowboy Bebop',
            'Crash Landing on You',
            'Slam Dunk',
            'Haruhi Suzumiya',
        ])->pluck('id');

        $alice->media()->syncWithoutDetaching($ids);
    }
}