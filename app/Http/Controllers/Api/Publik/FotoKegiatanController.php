<?php

namespace App\Http\Controllers\Api\Publik;

use App\Http\Controllers\Controller;
use App\Models\FotoKegiatan;
use Illuminate\Http\JsonResponse;

class FotoKegiatanController extends Controller
{
    /**
     * GET /api/publik/foto-kegiatan
     */
    public function index(): JsonResponse
    {
        $items = FotoKegiatan::query()
            ->where('is_aktif', true)
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->get(['id', 'judul', 'keterangan', 'foto_path', 'urutan']);

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }
}
