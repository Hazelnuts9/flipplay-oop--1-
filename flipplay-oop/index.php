<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Models/Media.php';
require_once __DIR__ . '/src/Models/Anime.php';
require_once __DIR__ . '/src/Models/Drama.php';
require_once __DIR__ . '/src/Models/Manga.php';
require_once __DIR__ . '/src/Models/LightNovel.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Services/Library.php';
require_once __DIR__ . '/src/Services/Menu.php';

use FlipPlay\Models\Anime;
use FlipPlay\Models\Drama;
use FlipPlay\Models\LightNovel;
use FlipPlay\Models\Manga;
use FlipPlay\Services\Library;
use FlipPlay\Services\Menu;

// Data awal (contoh) supaya library tidak kosong saat program dimulai
$library = new Library();

foreach ([
    new Anime(1, "Cowboy Bebop", 1998, ["Action", "Sci-Fi"], "Sunrise", 26),
    new Anime(2, "Frieren: Beyond Journey's End", 2023, ["Fantasy", "Adventure"], "Madhouse", 28),
    new Drama(3, "Crash Landing on You", 2019, ["Romance", "Comedy"], "Korea Selatan", 16),
    new Drama(4, "Reply 1988", 2015, ["Family", "Slice of Life"], "Korea Selatan", 20),
    new Manga(5, "Slam Dunk", 1990, ["Sports", "Comedy"], "Takehiko Inoue", 31),
    new Manga(6, "Monster", 1994, ["Thriller", "Mystery"], "Naoki Urasawa", 18),
    new LightNovel(7, "Haruhi Suzumiya", 2003, ["Comedy", "Sci-Fi"], "Nagaru Tanigawa", 11),
] as $media) {
    $library->addMedia($media);
}

(new Menu($library))->run();
