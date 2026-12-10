<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    // GET /api/media?search=frieren&type=anime&with_users=1
    public function index(Request $request)
    {
        $media = Media::query()
            ->search($request->string('search')->trim()->toString())
            ->when($request->query('type'), fn ($query, $type) => $query->where('type', $type))
            ->when($request->boolean('with_users'), fn ($query) => $query->with('users')) // eager loading
            ->withCount('users')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return MediaResource::collection($media);
    }

    // GET /api/media/{media}  (Route Model Binding: ID tidak ketemu -> otomatis 404)
    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load('users'));
    }

    // POST /api/media
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    // PUT/PATCH /api/media/{media}
    public function update(StoreMediaRequest $request, Media $media): MediaResource
    {
        $media->update($request->validated());

        return new MediaResource($media);
    }

    // DELETE /api/media/{media}  (baris pivot ikut terhapus lewat cascadeOnDelete)
    public function destroy(Media $media): JsonResponse
    {
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}