<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\PeluangBisnisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PeluangBisnisController extends Controller
{
    public function __construct(
        protected PeluangBisnisService $peluangService
    ) {}

    /**
     * GET /api/admin/peluang-bisnis
     */
    public function index(): JsonResponse
    {
        $peluangList = $this->peluangService->getAllPeluangAdmin();

        return response()->json([
            'success' => true,
            'data' => $peluangList,
        ]);
    }

    /**
     * POST /api/admin/peluang-bisnis
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kategori_produk_id' => 'required|exists:kategori_produk,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kapasitas' => 'nullable|string|max:255',
            'target_volume' => 'nullable|string|max:255',
        ]);

        $peluang = $this->peluangService->createPeluang($request->user(), $validated);

        return response()->json([
            'success' => true,
            'message' => 'Peluang bisnis berhasil dibuat.',
            'data' => $peluang,
        ], 201);
    }

    /**
     * PUT /api/admin/peluang-bisnis/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'kategori_produk_id' => 'required|exists:kategori_produk,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kapasitas' => 'nullable|string|max:255',
            'target_volume' => 'nullable|string|max:255',
            'status' => 'required|in:terbuka,ditutup',
        ]);

        $peluang = $this->peluangService->updatePeluang($id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Peluang bisnis berhasil diperbarui.',
            'data' => $peluang,
        ]);
    }

    /**
     * DELETE /api/admin/peluang-bisnis/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $this->peluangService->deletePeluang($id);

        return response()->json([
            'success' => true,
            'message' => 'Peluang bisnis berhasil dihapus.',
        ]);
    }

    /**
     * POST /api/admin/peluang-bisnis/{id}/status
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:terbuka,ditutup',
        ]);

        $peluang = $this->peluangService->updateStatus($request->user(), $id, $request->status);

        return response()->json([
            'success' => true,
            'message' => "Status peluang bisnis diubah menjadi {$request->status}.",
            'data' => $peluang,
        ]);
    }
}
