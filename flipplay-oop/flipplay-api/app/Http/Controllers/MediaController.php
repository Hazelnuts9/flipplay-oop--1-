<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Dipakai di dua tempat:
 * - Public       : GET /api/media dan GET /api/media/{media}     (index, show)
 * - Creator Studio: /api/creator/media (index, show, store, update, destroy) -> hanya role creator
 */
class MediaController extends Controller
{
    // GET /api/media?search=frieren&type=anime&with_users=1
public function index(Request $request)
{
    $media = Media::query()
        ->search($request->string('search')->trim()->toString())
        ->when(
            $request->query('type'),
            fn ($query, $type) => $query->where('type', $type)
        )
        ->when(
            $request->boolean('with_users'),
            fn ($query) => $query->with('users')
        )
        ->withCount('users')
        ->orderBy('id')
        ->get();

    return MediaResource::collection($media);
}
    // GET /api/media/{media}  (Route Model Binding: ID tidak ketemu -> otomatis 404)
    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load('users'));
    }

    // POST /api/creator/media  (JSON atau form-data kalau ada file)
    public function store(StoreMediaRequest $request): JsonResponse
    {
        // 'thumbnail' (objek file) tidak boleh ikut ke database, hanya path-nya
        $data = $request->safe()->except(['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            // Disimpan di storage/app/public/thumbnails (disk public), nama file di-random
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    // PUT/PATCH /api/creator/media/{media}
    // Catatan: PATCH + form-data tidak terbaca oleh PHP. Untuk upload saat update,
    // kirim POST dengan field tambahan _method = PATCH.
    public function update(StoreMediaRequest $request, Media $media): MediaResource
    {
        $data = $request->safe()->except(['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            // Hapus file lama supaya storage tidak menumpuk
            if ($media->thumbnail_path) {
                Storage::disk('public')->delete($media->thumbnail_path);
            }

            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media->update($data);

        return new MediaResource($media);
    }

    // DELETE /api/creator/media/{media}  (baris pivot ikut terhapus lewat cascadeOnDelete)
    public function destroy(Media $media): JsonResponse
    {
        if ($media->thumbnail_path) {
            Storage::disk('public')->delete($media->thumbnail_path);
        }

        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}