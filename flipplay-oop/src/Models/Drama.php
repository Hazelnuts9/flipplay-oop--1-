<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class Drama extends Media
{
    public function __construct(
        int $id,
        string $title,
        int $year,
        array $genres,
        private string $country,
        private int $episodes,
    ) {
        parent::__construct($id, $title, $year, $genres);
    }

    public function getType(): string
    {
        return "Drama";
    }

    protected function getExtraInfo(): string
    {
        return "{$this->country}, {$this->episodes} episode";
    }
}
