<?php

declare(strict_types=1);

/**
 * FlipPlay - Prototype Backend Engine (PHP OOP)
 * Simulasi otomatis (tanpa input). Jalankan: php demo.php
 *
 * Catatan: data media di bawah hanya contoh untuk simulasi.
 */

require_once __DIR__ . '/src/Models/Media.php';
require_once __DIR__ . '/src/Models/Anime.php';
require_once __DIR__ . '/src/Models/Drama.php';
require_once __DIR__ . '/src/Models/Manga.php';
require_once __DIR__ . '/src/Models/LightNovel.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Services/Library.php';

use FlipPlay\Models\Anime;
use FlipPlay\Models\Drama;
use FlipPlay\Models\LightNovel;
use FlipPlay\Models\Manga;
use FlipPlay\Models\User;
use FlipPlay\Services\Library;

// ---------- Fungsi bantu untuk tampilan terminal ----------
function printTitle(string $text): void
{
    echo PHP_EOL . str_repeat("=", 60) . PHP_EOL;
    echo $text . PHP_EOL;
    echo str_repeat("=", 60) . PHP_EOL;
}

function printList(array $items): void
{
    if (count($items) === 0) {
        echo "(tidak ada hasil)" . PHP_EOL;
        return;
    }

    foreach ($items as $number => $media) {
        // Polymorphism: getSummary() dipakai sama, isinya mengikuti jenis media
        echo ($number + 1) . ". " . $media->getSummary() . PHP_EOL;
    }
}

echo "FLIPPLAY - Prototype Backend Engine" . PHP_EOL;

$library = new Library();

// ---------- 1. Menambahkan media ke library ----------
printTitle("1. MENAMBAHKAN MEDIA KE LIBRARY");

$mediaList = [
    new Anime(1, "Cowboy Bebop", 1998, ["Action", "Sci-Fi"], "Sunrise", 26),
    new Anime(2, "Frieren: Beyond Journey's End", 2023, ["Fantasy", "Adventure"], "Madhouse", 28),
    new Drama(3, "Crash Landing on You", 2019, ["Romance", "Comedy"], "Korea Selatan", 16),
    new Drama(4, "Reply 1988", 2015, ["Family", "Slice of Life"], "Korea Selatan", 20),
    new Manga(5, "Slam Dunk", 1990, ["Sports", "Comedy"], "Takehiko Inoue", 31),
    new Manga(6, "Monster", 1994, ["Thriller", "Mystery"], "Naoki Urasawa", 18),
    new LightNovel(7, "Haruhi Suzumiya", 2003, ["Comedy", "Sci-Fi"], "Nagaru Tanigawa", 11),
];

foreach ($mediaList as $media) {
    $library->addMedia($media);
    echo "+ Ditambahkan: " . $media->getSummary() . PHP_EOL;
}

echo PHP_EOL . "Total media di library: " . $library->count() . PHP_EOL;

// ---------- 2. Menampilkan daftar media yang tersedia ----------
printTitle("2. DAFTAR MEDIA YANG TERSEDIA");
printList($library->getAll());

// ---------- 3. Mencari media berdasarkan judul ----------
printTitle("3. PENCARIAN MEDIA BERDASARKAN JUDUL");

foreach (["frieren", "xyz"] as $keyword) {
    echo "Kata kunci \"{$keyword}\":" . PHP_EOL;
    printList($library->searchByTitle($keyword));
    echo PHP_EOL;
}

// ---------- 4. Menampilkan informasi detail suatu media ----------
printTitle("4. DETAIL MEDIA");

foreach ([3, 99] as $id) {
    $media = $library->findById($id);

    if ($media === null) {
        echo "Media dengan ID {$id} tidak ditemukan." . PHP_EOL . PHP_EOL;
        continue;
    }

    echo $media->getDetail() . PHP_EOL . PHP_EOL;
}

// ---------- 5. Menampilkan koleksi media milik pengguna ----------
printTitle("5. KOLEKSI MEDIA MILIK PENGGUNA");

$user = new User("Alice");
echo "Pengguna: " . $user->getName() . PHP_EOL . PHP_EOL;

// ID 3 sengaja dimasukkan dua kali untuk menguji pencegahan duplikat
foreach ([1, 3, 5, 7, 3] as $id) {
    $media = $library->findById($id);

    if ($media === null) {
        continue;
    }

    $status = $user->addToCollection($media)
        ? "ditambahkan ke koleksi"
        : "sudah ada di koleksi (dilewati)";

    echo "- {$media->getTitle()}: {$status}" . PHP_EOL;
}

echo PHP_EOL . "Koleksi {$user->getName()}:" . PHP_EOL;
printList($user->getCollection());

// ---------- 6. Bonus: validasi data ----------
printTitle("6. BONUS: VALIDASI DATA");

try {
    $library->addMedia(new Anime(1, "Judul Duplikat", 2000, ["Test"], "Studio X", 12));
} catch (InvalidArgumentException $e) {
    echo "Ditolak  : " . $e->getMessage() . PHP_EOL;
}

try {
    // Sengaja salah: findById() meminta int, bukan string
    $library->findById("abc");
} catch (TypeError $e) {
    echo "Tipe salah: " . explode(", called", $e->getMessage())[0] . PHP_EOL;
}

echo PHP_EOL . "Simulasi selesai." . PHP_EOL;
