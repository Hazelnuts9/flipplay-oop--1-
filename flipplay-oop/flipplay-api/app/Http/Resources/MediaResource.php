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

            // Hanya muncul kalau relasi sudah di-load / dihitung
            'users'       => UserResource::collection($this->whenLoaded('users')),
            'users_count' => $this->whenCounted('users'),

            // Hanya muncul saat media diambil lewat koleksi pengguna (data dari tabel pivot)
            'added_at'   => $this->whenPivotLoaded('media_user', fn () => $this->pivot->created_at),

            'created_at' => $this->created_at,
        ];
    }
}