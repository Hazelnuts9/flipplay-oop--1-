<?php

declare(strict_types=1);

namespace FlipPlay\Models;

abstract class Media
{
    
    public function __construct(
        private int $id,
        private string $title,
        private int $year,
        private array $genres = [],
    ) {
    }

    // ---------- Getter: satu-satunya jalan membaca data private ----------
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function getGenres(): array
    {
        return $this->genres;
    }

    //Wajib diisi oleh class turunan (polymorphism)
    abstract public function getType(): string;

    abstract protected function getExtraInfo(): string;

    //Method yang diwariskan ke semua turunan
    public function getSummary(): string
    {
        return "[{$this->getType()}] {$this->title} ({$this->year})";
    }

    public function getDetail(): string
    {
        return implode(PHP_EOL, [
            $this->getSummary(),
            "    Genre : " . $this->formatGenres(),
            "    Info  : " . $this->getExtraInfo(),
        ]);
    }

    // protected = bisa dipakai class turunan, tapi tidak dari luar
    protected function formatGenres(): string
    {
        return implode(", ", $this->genres);
    }
}
