<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    // 1. Menampilkan semua media & pencarian berdasarkan judul (?search=...)
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        return MediaResource::collection($query->get());
    }

    // 2. Menambahkan media baru
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return response()->json([
            'message' => 'Media berhasil ditambahkan',
            'data'    => new MediaResource($media),
        ], 201);
    }

    // 3. Menampilkan detail satu media beserta pengguna yang menyimpannya
    public function show(Media $medium)
    {
        $medium->load('users');

        return new MediaResource($medium);
    }

    // 4. Mengubah data media
    public function update(UpdateMediaRequest $request, Media $medium)
    {
        $medium->update($request->validated());

        return response()->json([
            'message' => 'Media berhasil diperbarui',
            'data'    => new MediaResource($medium),
        ]);
    }

    // 5. Menghapus media
    public function destroy(Media $medium)
    {
        $medium->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus',
        ]);
    }

    // === CUSTOM ACTION: KELOLA KOLEKSI PENGGUNA ===

    // 6. Menampilkan koleksi media milik seorang pengguna
    public function userCollection(User $user)
    {
        return response()->json([
            'user'    => $user->name,
            'koleksi' => MediaResource::collection($user->media),
        ]);
    }

    // 7. Menambahkan media ke koleksi pribadi pengguna
    public function addToCollection(Request $request, User $user)
    {
        $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        // Cek apakah media sudah ada di koleksi user (mencegah duplikasi)
        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json([
                'message' => 'Media ini sudah ada di dalam koleksi pengguna.',
            ], 409);
        }

        $user->media()->attach($request->media_id);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna.',
            'koleksi' => MediaResource::collection($user->media()->get()),
        ], 201);
    }

    // 8. Menghapus media dari koleksi pengguna
    public function removeFromCollection(User $user, Media $medium)
    {
        if (!$user->media()->where('media_id', $medium->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna.',
            ], 404);
        }

        $user->media()->detach($medium->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ]);
    }
}
