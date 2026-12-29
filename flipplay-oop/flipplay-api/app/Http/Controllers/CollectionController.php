<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;

/**
 * Koleksi pribadi pengguna yang sedang login.
 * Pemilik koleksi diambil dari token JWT, jadi pengguna tidak bisa
 * membuka atau mengubah koleksi milik orang lain.
 */
class CollectionController extends Controller
{
    // GET /api/collection
    public function index()
    {
        $user = auth('api')->user();
        $media = $user->media()->orderBy('media.id')->get();

        return MediaResource::collection($media)->additional([
            'user'    => $user->name,
            'total'   => $media->count(),
            'summary' => $media->countBy('type_label'),
        ]);
    }

    // POST /api/collection   body: { "media_id": 2 }   (attach)
    public function store(AddToCollectionRequest $request): JsonResponse
    {
        $user = auth('api')->user();
        $media = Media::findOrFail($request->validated('media_id'));

        if ($user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => "\"{$media->title}\" sudah ada di koleksi Anda",
            ], 409);
        }

        $user->media()->attach($media->id);

        return response()->json([
            'message' => "\"{$media->title}\" berhasil ditambahkan ke koleksi Anda",
            'data'    => new MediaResource($media),
        ], 201);
    }

    // DELETE /api/collection/{media}   (detach)
    public function destroy(Media $media): JsonResponse
    {
        $user = auth('api')->user();

        if (! $user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => "\"{$media->title}\" tidak ada di koleksi Anda",
            ], 404);
        }

        $user->media()->detach($media->id);

        return response()->json([
            'message' => "\"{$media->title}\" dihapus dari koleksi Anda",
        ]);
    }
}