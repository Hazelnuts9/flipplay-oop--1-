<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    // Data awal yang sama dengan index.php / demo.php versi OOP
    public function run(): void
    {
        $items = [
            ['type' => 'anime',       'title' => 'Cowboy Bebop',                  'year' => 1998, 'genres' => ['Action', 'Sci-Fi'],         'creator' => 'Sunrise',         'total' => 26],
            ['type' => 'anime',       'title' => "Frieren: Beyond Journey's End", 'year' => 2023, 'genres' => ['Fantasy', 'Adventure'],     'creator' => 'Madhouse',        'total' => 28],
            ['type' => 'drama',       'title' => 'Crash Landing on You',          'year' => 2019, 'genres' => ['Romance', 'Comedy'],        'creator' => 'Korea Selatan',   'total' => 16],
            ['type' => 'drama',       'title' => 'Reply 1988',                    'year' => 2015, 'genres' => ['Family', 'Slice of Life'],  'creator' => 'Korea Selatan',   'total' => 20],
            ['type' => 'manga',       'title' => 'Slam Dunk',                     'year' => 1990, 'genres' => ['Sports', 'Comedy'],         'creator' => 'Takehiko Inoue',  'total' => 31],
            ['type' => 'manga',       'title' => 'Monster',                       'year' => 1994, 'genres' => ['Thriller', 'Mystery'],      'creator' => 'Naoki Urasawa',   'total' => 18],
            ['type' => 'light_novel', 'title' => 'Haruhi Suzumiya',               'year' => 2003, 'genres' => ['Comedy', 'Sci-Fi'],         'creator' => 'Nagaru Tanigawa', 'total' => 11],
        ];

        foreach ($items as $item) {
            Media::firstOrCreate(['title' => $item['title']], $item);
        }
    }
}