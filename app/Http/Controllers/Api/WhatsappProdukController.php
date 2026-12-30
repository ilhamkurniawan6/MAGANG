<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\KategoriProduk;
use App\Services\ProdukService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class WhatsappProdukController extends Controller
{
    public function __construct(
        protected ProdukService $produkService
    ) {}

    public function store(Request $request): JsonResponse
    {
        // Validasi token integrasi n8n.
        $expectedToken = (string) config('services.whatsapp_link.token');
        $providedToken = (string) $request->header('X-Integration-Token');

        if (
            $expectedToken === '' ||
            $providedToken === '' ||
            !hash_equals($expectedToken, $providedToken)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak diizinkan.',
            ], 401);
        }

        // Validasi input.
        $validator = Validator::make($request->all(), [
            'phone' => [
                'required',
                'string',
                'regex:/^62[0-9]{8,13}$/',
            ],
            'nama_produk' => 'required|string|max:255',
            'kategori_produk_id' => 'required|exists:kategori_produk,id',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto_produk' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Cari akun berdasarkan nomor WhatsApp terverifikasi.
        $user = User::where('no_wa', $data['phone'])
            ->whereNotNull('wa_verified_at')
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor WhatsApp belum terhubung dengan akun MADIKA.',
            ], 403);
        }

        if ($user->umkm->status_verifikasi !== 'verified') {
            return response()->json([
                'success' => false,
                'message' => 'Profil UMKM Anda belum terverifikasi. Pengajuan produk melalui WhatsApp belum dapat dilakukan.',
            ], 403);
        }

        // Pastikan kategori tersedia.
        $kategori = KategoriProduk::find($data['kategori_produk_id']);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori produk tidak ditemukan.',
            ], 422);
        }

        try {
            $foto = $request->file('foto_produk');

            $produk = $this->produkService->createProduk(
                $user,
                [
                    'nama_produk' => $data['nama_produk'],
                    'kategori_produk_id' => $data['kategori_produk_id'],
                    'harga' => $data['harga'],
                    'deskripsi' => $data['deskripsi'],
                ],
                $foto
            );

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diajukan dan menunggu moderasi admin.',
                'data' => [
                    'id' => $produk->id,
                    'nama_produk' => $produk->nama_produk,
                    'kategori' => $kategori->nama_kategori,
                    'harga' => $produk->harga,
                    'foto_url' => $produk->foto_url,
                    'status' => $produk->status,
                ],
            ], 201);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan produk.',
            ], 500);
        }
    }
}
