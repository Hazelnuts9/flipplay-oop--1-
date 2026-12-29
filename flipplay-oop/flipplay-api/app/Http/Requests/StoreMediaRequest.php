<?php

namespace App\Http\Requests;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pembatasan akses dilakukan oleh middleware (auth:api + role:creator)
        return true;
    }

    public function rules(): array
    {
        // POST/PUT: semua field wajib. PATCH: hanya field yang dikirim yang divalidasi.
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'type'     => ['bail', $presence, Rule::in(Media::TYPES)],
            'title'    => [
                'bail',
                $presence,
                'string',
                'max:255',
                // ignore(): saat update, judul milik media itu sendiri tidak dianggap duplikat
                Rule::unique('media', 'title')->ignore($this->route('media')),
            ],
            'year'     => ['bail', $presence, 'integer', 'between:1900,2100'],
            'genres'   => ['bail', $presence, 'array', 'min:1'],
            'genres.*' => ['bail', 'string', 'max:50', 'distinct'],
            'creator'  => ['bail', $presence, 'string', 'max:255'],
            'total'    => ['bail', $presence, 'integer', 'between:1,10000'],

            // File upload: opsional, harus gambar, format dibatasi, maksimal 2 MB (2048 KB)
            'thumbnail' => ['bail', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required'    => 'Jenis media wajib diisi',
            'type.in'          => 'Jenis media harus salah satu dari: anime, drama, manga, light_novel',
            'title.required'   => 'Judul media wajib diisi',
            'title.string'     => 'Judul media harus berupa teks',
            'title.unique'     => 'Judul media sudah ada, gunakan judul lain',
            'year.required'    => 'Tahun rilis wajib diisi',
            'year.integer'     => 'Tahun rilis harus berupa angka',
            'year.between'     => 'Tahun rilis harus antara 1900 dan 2100',
            'genres.required'  => 'Genre wajib diisi',
            'genres.array'     => 'Genre harus berupa array, contoh: ["Action", "Comedy"]',
            'genres.min'       => 'Genre minimal berisi satu item',
            'creator.required' => 'Studio / negara asal / penulis wajib diisi',
            'creator.string'   => 'Studio / negara asal / penulis harus berupa teks',
            'total.required'   => 'Jumlah episode / jilid wajib diisi',
            'total.integer'    => 'Jumlah episode / jilid harus berupa angka',
            'total.between'    => 'Jumlah episode / jilid harus antara 1 dan 10000',

            'thumbnail.image'    => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes'    => 'Thumbnail harus berformat jpg, jpeg, png, atau webp',
            'thumbnail.max'      => 'Ukuran thumbnail maksimal 2 MB',
            'thumbnail.uploaded' => 'Thumbnail gagal diunggah, periksa ukuran dan format file',
        ];
    }
}