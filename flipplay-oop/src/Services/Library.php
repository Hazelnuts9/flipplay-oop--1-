<?php

declare(strict_types=1);

namespace FlipPlay\Services;

use FlipPlay\Models\Media;
use InvalidArgumentException;

class Library
{
    /** @var Media[] key = ID media */
    private array $items = [];

    public function addMedia(Media $media): void
    {
        if (isset($this->items[$media->getId()])) {
            throw new InvalidArgumentException(
                "Media dengan ID {$media->getId()} sudah ada di library."
            );
        }

        $this->items[$media->getId()] = $media;
    }

    public function getAll(): array
    {
        return array_values($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    // ID berikutnya = ID terbesar + 1 (dipakai saat menambah media lewat menu)
    public function nextId(): int
    {
        return $this->items === [] ? 1 : max(array_keys($this->items)) + 1;
    }

    // ?Media = mengembalikan Media, atau null jika tidak ditemukan
    public function findById(int $id): ?Media
    {
        return $this->items[$id] ?? null;
    }

    public function searchByTitle(string $keyword): array
    {
        return array_values(array_filter(
            $this->items,
            fn (Media $media): bool => stripos($media->getTitle(), $keyword) !== false
        ));
    }
}
