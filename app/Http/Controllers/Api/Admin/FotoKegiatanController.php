<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoKegiatan;
use App\Services\StorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FotoKegiatanController extends Controller
{
    public function __construct(
        protected StorageService $storageService
    ) {}

    /**
     * GET /api/admin/foto-kegiatan
     */
    public function index(): JsonResponse
    {
        $items = FotoKegiatan::query()
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * POST /api/admin/foto-kegiatan
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0|max:999',
            'is_aktif' => 'nullable',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $path = $this->storageService->uploadFile($request->file('foto'), 'kegiatan');

        $item = FotoKegiatan::create([
            'judul' => $validated['judul'],
            'keterangan' => $validated['keterangan'] ?? null,
            'foto_path' => $path,
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'is_aktif' => $request->has('is_aktif') ? $request->boolean('is_aktif') : true,
            'created_by' => $request->user()?->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto kegiatan berhasil diunggah.',
            'data' => $item,
        ], 201);
    }

    /**
     * POST/PUT /api/admin/foto-kegiatan/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $item = FotoKegiatan::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0|max:999',
            'is_aktif' => 'nullable',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('foto')) {
            $newPath = $this->storageService->uploadFile($request->file('foto'), 'kegiatan');
            $this->storageService->deleteFile($item->foto_path);
            $item->foto_path = $newPath;
        }

        $item->judul = $validated['judul'];
        $item->keterangan = $validated['keterangan'] ?? null;
        $item->urutan = (int) ($validated['urutan'] ?? $item->urutan);
        if ($request->has('is_aktif')) {
            $item->is_aktif = $request->boolean('is_aktif');
        }
        $item->save();

        return response()->json([
            'success' => true,
            'message' => 'Foto kegiatan berhasil diperbarui.',
            'data' => $item->fresh(),
        ]);
    }

    /**
     * PATCH /api/admin/foto-kegiatan/{id}/toggle
     */
    public function toggle(int $id): JsonResponse
    {
        $item = FotoKegiatan::findOrFail($id);
        $item->is_aktif = !$item->is_aktif;
        $item->save();

        return response()->json([
            'success' => true,
            'message' => $item->is_aktif ? 'Foto kegiatan diaktifkan.' : 'Foto kegiatan dinonaktifkan.',
            'data' => $item,
        ]);
    }

    /**
     * DELETE /api/admin/foto-kegiatan/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $item = FotoKegiatan::findOrFail($id);
        $this->storageService->deleteFile($item->foto_path);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Foto kegiatan berhasil dihapus.',
        ]);
    }
}
