<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return UserResource::collection(
            User::withCount('media')->orderBy('id')->get()
        );
    }

    // GET /api/users/{user}
    public function show(User $user): UserResource
    {
        return new UserResource($user->loadCount('media'));
    }

    // ---------- Custom action 1: lihat koleksi milik pengguna ----------
    // GET /api/users/{user}/collection
    public function collection(User $user)
    {
        $media = $user->media()->orderBy('media.id')->get();

        return MediaResource::collection($media)->additional([
            'user'    => $user->name,
            'total'   => $media->count(),
            'summary' => $media->countBy('type_label'), // pengganti "Ringkasan: Anime (2) Drama (1)"
        ]);
    }

    // ---------- Custom action 2: tambah media ke koleksi (attach) ----------
    // POST /api/users/{user}/collection   body: { "media_id": 2 }
    public function addToCollection(AddToCollectionRequest $request, User $user): JsonResponse
    {
        $media = Media::findOrFail($request->validated('media_id'));

        // Pengganti User::addToCollection() yang return false kalau sudah ada
        if ($user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => "\"{$media->title}\" sudah ada di koleksi {$user->name}",
            ], 409);
        }

        $user->media()->attach($media->id);

        return response()->json([
            'message' => "\"{$media->title}\" berhasil ditambahkan ke koleksi {$user->name}",
            'data'    => new MediaResource($media),
        ], 201);
    }

    // ---------- Custom action 3: hapus media dari koleksi (detach) ----------
    // DELETE /api/users/{user}/collection/{media}
    public function removeFromCollection(User $user, Media $media): JsonResponse
    {
        // Pengganti User::removeFromCollection() yang return false kalau ID tidak ada
        if (! $user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => "\"{$media->title}\" tidak ada di koleksi {$user->name}",
            ], 404);
        }

        $user->media()->detach($media->id);

        return response()->json([
            'message' => "\"{$media->title}\" dihapus dari koleksi {$user->name}",
        ]);
    }
}