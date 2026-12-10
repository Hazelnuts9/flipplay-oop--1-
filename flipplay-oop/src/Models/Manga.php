<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class Manga extends Media
{
    public function __construct(
        int $id,
        string $title,
        int $year,
        array $genres,
        private string $author,
        private int $volumes,
    ) {
        parent::__construct($id, $title, $year, $genres);
    }

    public function getType(): string
    {
        return "Manga";
    }

    protected function getExtraInfo(): string
    {
        return "Karya {$this->author}, {$this->volumes} jilid";
    }
}
