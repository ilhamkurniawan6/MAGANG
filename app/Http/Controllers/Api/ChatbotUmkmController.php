<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatbotUmkmController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'       => 'required|exists:users,id',
            'kategori_id'   => 'required|exists:kategori_umkm,id',
            'nama_usaha'    => 'required|string|max:255',
            'pemilik'       => 'required|string|max:255',
            'alamat'        => 'required|string',
            'no_telepon'    => 'required|string|max:30',
            'email_usaha'   => 'nullable|email|max:255',
            'deskripsi_usaha' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data pendaftaran belum lengkap.',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        $existing = Umkm::where('user_id', $data['user_id'])->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini sudah memiliki pendaftaran UMKM.'
            ], 409);
        }

        $umkm = Umkm::create([
            'user_id' => $data['user_id'],
            'kategori_id' => $data['kategori_id'],
            'nama_usaha' => $data['nama_usaha'],
            'pemilik' => $data['pemilik'],
            'alamat' => $data['alamat'],
            'no_telepon' => $data['no_telepon'],
            'email_usaha' => $data['email_usaha'] ?? null,
            'deskripsi_usaha' => $data['deskripsi_usaha'],
            'status_verifikasi' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran UMKM berhasil dikirim dan menunggu verifikasi admin.',
            'data' => [
                'id' => $umkm->id,
                'nama_usaha' => $umkm->nama_usaha,
                'status_verifikasi' => $umkm->status_verifikasi
            ]
        ], 201);
    }
}
