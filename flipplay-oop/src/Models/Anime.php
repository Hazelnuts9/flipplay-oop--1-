<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class Anime extends Media
{
    public function __construct(
        int $id,
        string $title,
        int $year,
        array $genres,
        private string $studio,
        private int $episodes,
    ) {
        parent::__construct($id, $title, $year, $genres);
    }

    public function getType(): string
    {
        return "Anime";
    }

    protected function getExtraInfo(): string
    {
        return "Studio {$this->studio}, {$this->episodes} episode";
    }
}
