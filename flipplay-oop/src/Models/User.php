<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class User
{
    /** @var Media[] koleksi milik pengguna, key = ID media (mencegah duplikat) */
    private array $collection = [];

    public function __construct(private string $name)
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    // Mengembalikan true jika berhasil, false jika media sudah ada di koleksi
    public function addToCollection(Media $media): bool
    {
        if ($this->hasMedia($media)) {
            return false;
        }

        $this->collection[$media->getId()] = $media;
        return true;
    }

    // Mengembalikan true jika berhasil dihapus, false jika ID tidak ada di koleksi
    public function removeFromCollection(int $id): bool
    {
        if (!isset($this->collection[$id])) {
            return false;
        }

        unset($this->collection[$id]);
        return true;
    }

    public function hasMedia(Media $media): bool
    {
        return isset($this->collection[$media->getId()]);
    }

    public function getCollection(): array
    {
        return array_values($this->collection);
    }
}
