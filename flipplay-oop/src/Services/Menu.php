<?php

declare(strict_types=1);

namespace FlipPlay\Services;

use FlipPlay\Models\Anime;
use FlipPlay\Models\Drama;
use FlipPlay\Models\LightNovel;
use FlipPlay\Models\Manga;
use FlipPlay\Models\Media;
use FlipPlay\Models\User;
use RuntimeException;

/**
 * Menu = lapisan interaksi di terminal. Menerima input pengguna lalu
 * memanggil Library dan User; semua logika bisnis tetap ada di class tersebut.
 */
class Menu
{
    private User $user;

    public function __construct(private Library $library)
    {
    }

    public function run(): void
    {
        echo "FLIPPLAY - Prototype Backend Engine (Mode Interaktif)" . PHP_EOL . PHP_EOL;

        try {
            $this->user = new User($this->askRequired("Masukkan nama kamu"));
            echo PHP_EOL . "Selamat datang, {$this->user->getName()}!" . PHP_EOL;

            do {
                $this->showMenu();
                $keepRunning = $this->handle($this->ask("Pilih menu"));
            } while ($keepRunning);
        } catch (RuntimeException) {
            echo PHP_EOL; // input ditutup (Ctrl+Z lalu Enter di Windows)
        }

        echo PHP_EOL . "Terima kasih sudah memakai FlipPlay. Sampai jumpa!" . PHP_EOL;
    }

    // ---------- Menu utama ----------
    private function showMenu(): void
    {
        $this->title("MENU FLIPPLAY");
        echo "1. Lihat semua media" . PHP_EOL;
        echo "2. Cari media berdasarkan judul" . PHP_EOL;
        echo "3. Lihat detail media" . PHP_EOL;
        echo "4. Tambah media baru ke library" . PHP_EOL;
        echo "5. Tambah media ke koleksi saya" . PHP_EOL;
        echo "6. Lihat koleksi saya" . PHP_EOL;
        echo "7. Hapus media dari koleksi saya" . PHP_EOL;
        echo "0. Keluar" . PHP_EOL . PHP_EOL;
    }

    // Mengembalikan false jika pengguna memilih keluar
    private function handle(string $choice): bool
    {
        echo PHP_EOL;

        switch ($choice) {
            case "1":
                $this->listAll();
                break;
            case "2":
                $this->search();
                break;
            case "3":
                $this->showDetail();
                break;
            case "4":
                $this->addNewMedia();
                break;
            case "5":
                $this->addToCollection();
                break;
            case "6":
                $this->showCollection();
                break;
            case "7":
                $this->removeFromCollection();
                break;
            case "0":
                return false;
            default:
                echo "! Pilihan tidak valid. Ketik angka 0 sampai 7." . PHP_EOL;
        }

        return true;
    }

    // ---------- Fitur ----------
    private function listAll(): void
    {
        $this->title("DAFTAR MEDIA ({$this->library->count()} judul)");
        $this->showList($this->library->getAll());
    }

    private function search(): void
    {
        $keyword = $this->askRequired("Kata kunci judul");

        echo PHP_EOL . "Hasil pencarian \"{$keyword}\":" . PHP_EOL;
        $this->showList($this->library->searchByTitle($keyword));
    }

    private function showDetail(): void
    {
        $media = $this->library->findById($this->askInt("Masukkan ID media", 1, 999999));

        if ($media === null) {
            echo "! Media tidak ditemukan." . PHP_EOL;
            return;
        }

        echo PHP_EOL . $media->getDetail() . PHP_EOL;
        echo "    Koleksi: " . ($this->user->hasMedia($media) ? "ada di koleksimu" : "belum ada di koleksimu") . PHP_EOL;
    }

    private function addNewMedia(): void
    {
        echo "Jenis media: 1) Anime  2) Drama  3) Manga  4) Light Novel" . PHP_EOL;
        $type = $this->askInt("Pilih jenis", 1, 4);

        $title = $this->askRequired("Judul");
        $year = $this->askInt("Tahun rilis", 1900, 2100);
        $genres = array_values(array_filter(array_map(
            'trim',
            explode(",", $this->askRequired("Genre (pisahkan dengan koma)"))
        )));
        $id = $this->library->nextId();

        // Polymorphism: tiap jenis punya data tambahan yang berbeda
        $media = match ($type) {
            1 => new Anime($id, $title, $year, $genres, $this->askRequired("Studio"), $this->askInt("Jumlah episode", 1, 10000)),
            2 => new Drama($id, $title, $year, $genres, $this->askRequired("Negara asal"), $this->askInt("Jumlah episode", 1, 10000)),
            3 => new Manga($id, $title, $year, $genres, $this->askRequired("Penulis"), $this->askInt("Jumlah jilid", 1, 10000)),
            4 => new LightNovel($id, $title, $year, $genres, $this->askRequired("Penulis"), $this->askInt("Jumlah jilid", 1, 10000)),
        };

        $this->library->addMedia($media);
        echo PHP_EOL . "+ Berhasil ditambahkan dengan ID {$id}: " . $media->getSummary() . PHP_EOL;
    }

    private function addToCollection(): void
    {
        $media = $this->library->findById($this->askInt("Masukkan ID media", 1, 999999));

        if ($media === null) {
            echo "! Media tidak ditemukan." . PHP_EOL;
            return;
        }

        echo $this->user->addToCollection($media)
            ? "+ \"{$media->getTitle()}\" ditambahkan ke koleksimu." . PHP_EOL
            : "! \"{$media->getTitle()}\" sudah ada di koleksimu." . PHP_EOL;
    }

    private function showCollection(): void
    {
        $collection = $this->user->getCollection();

        $this->title("KOLEKSI " . strtoupper($this->user->getName()));
        $this->showList($collection);

        if (count($collection) > 0) {
            $perType = array_count_values(array_map(
                fn (Media $media): string => $media->getType(),
                $collection
            ));

            echo PHP_EOL . "Ringkasan:";
            foreach ($perType as $type => $total) {
                echo " {$type} ({$total})";
            }
            echo PHP_EOL;
        }
    }

    private function removeFromCollection(): void
    {
        $id = $this->askInt("Masukkan ID media yang dihapus", 1, 999999);

        echo $this->user->removeFromCollection($id)
            ? "- Media dengan ID {$id} dihapus dari koleksimu." . PHP_EOL
            : "! Media dengan ID {$id} tidak ada di koleksimu." . PHP_EOL;
    }

    // ---------- Tampilan ----------
    private function title(string $text): void
    {
        echo PHP_EOL . str_repeat("=", 50) . PHP_EOL . $text . PHP_EOL . str_repeat("=", 50) . PHP_EOL;
    }

    private function showList(array $items): void
    {
        if (count($items) === 0) {
            echo "(tidak ada data)" . PHP_EOL;
            return;
        }

        foreach ($items as $media) {
            echo "[ID {$media->getId()}] " . $media->getSummary() . PHP_EOL;
        }
    }

    // ---------- Input ----------
    private function ask(string $prompt): string
    {
        echo $prompt . ": ";
        $line = fgets(STDIN);

        if ($line === false) {
            throw new RuntimeException("Input ditutup.");
        }

        return trim($line);
    }

    private function askRequired(string $prompt): string
    {
        do {
            $answer = $this->ask($prompt);

            if ($answer === "") {
                echo "  ! Tidak boleh kosong." . PHP_EOL;
            }
        } while ($answer === "");

        return $answer;
    }

    private function askInt(string $prompt, int $min, int $max): int
    {
        while (true) {
            $answer = $this->ask($prompt);

            if (filter_var($answer, FILTER_VALIDATE_INT) !== false) {
                $number = (int) $answer;

                if ($number >= $min && $number <= $max) {
                    return $number;
                }
            }

            echo "  ! Masukkan angka antara {$min} dan {$max}." . PHP_EOL;
        }
    }
}