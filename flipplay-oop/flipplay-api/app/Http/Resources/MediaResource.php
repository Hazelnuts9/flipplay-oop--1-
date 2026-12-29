<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'type'       => $this->type,
            'type_label' => $this->type_label,
            'title'      => $this->title,
            'year'       => $this->year,
            'genres'     => $this->genres,
            'creator'    => $this->creator,
            'total'      => $this->total,
            'summary'    => $this->summary,
            'extra_info' => $this->extra_info,

            // File upload: path di storage + URL publik (lewat symlink public/storage)
            'thumbnail_path' => $this->thumbnail_path,
            'thumbnail_url'  => $this->thumbnail_path
                ? asset('storage/'.$this->thumbnail_path)
                : null,

            // Hanya muncul kalau relasi sudah di-load. Email sengaja tidak ditampilkan.
            'users' => $this->whenLoaded('users', fn () => $this->users->map(fn ($user) => [
                'id'   => $user->id,
                'name' => $user->name,
            ])),
            'users_count' => $this->whenCounted('users'),

            // Hanya muncul saat media diambil lewat koleksi pengguna (data dari tabel pivot)
            'added_at'   => $this->whenPivotLoaded('media_user', fn () => $this->pivot->created_at),

            'created_at' => $this->created_at,
        ];
    }
}