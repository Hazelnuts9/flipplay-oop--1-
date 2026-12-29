<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    // Pengganti hierarki Anime / Drama / Manga / LightNovel di versi OOP
    public const TYPES = ['anime', 'drama', 'manga', 'light_novel'];

    // Dituliskan eksplisit supaya nama tabel pasti "media"
    protected $table = 'media';

    protected $fillable = ['type', 'title', 'year', 'genres', 'creator', 'total', 'thumbnail_path'];

    protected function casts(): array
    {
        return [
            'genres' => 'array',   // JSON di database <-> array di PHP
            'year'   => 'integer',
            'total'  => 'integer',
        ];
    }

    // ---------- Relasi: Media dikoleksi banyak User (many-to-many) ----------
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    // ---------- Accessor: pengganti getType(), getSummary(), getExtraInfo() ----------
    protected function typeLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->type) {
            'anime'       => 'Anime',
            'drama'       => 'Drama',
            'manga'       => 'Manga',
            'light_novel' => 'Light Novel',
            default       => ucfirst((string) $this->type),
        });
    }

    protected function summary(): Attribute
    {
        return Attribute::get(fn () => "[{$this->type_label}] {$this->title} ({$this->year})");
    }

    // Polymorphism ala OOP: isi info tambahan mengikuti jenis media
    protected function extraInfo(): Attribute
    {
        return Attribute::get(fn () => match ($this->type) {
            'anime'                => "Studio {$this->creator}, {$this->total} episode",
            'drama'                => "{$this->creator}, {$this->total} episode",
            'manga', 'light_novel' => "Karya {$this->creator}, {$this->total} jilid",
            default                => '-',
        });
    }

    // ---------- Query scope: pengganti Library::searchByTitle() ----------
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where('title', 'like', "%{$keyword}%"));
    }
}