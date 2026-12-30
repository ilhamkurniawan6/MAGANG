<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WhatsappLinkCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\RateLimiter;

use Illuminate\Database\QueryException;

class WhatsappLinkController extends Controller
{
    /**
     * POST /api/whatsapp/link-code
     * Membuat kode penghubung dari akun website.
     */
    public function generate(Request $request): JsonResponse
    {
        $user = $request->user();

        // Maksimal 3 permintaan dalam 15 menit.
        $recentRequests = WhatsappLinkCode::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subMinutes(15))
            ->count();

        if ($recentRequests >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak permintaan kode. Silakan coba lagi nanti.',
            ], 429);
        }

        // Buat kode 8 karakter.
        $code = strtoupper(Str::random(8));

        DB::transaction(function () use ($user, $code) {
            // Nonaktifkan kode sebelumnya.
            WhatsappLinkCode::where('user_id', $user->id)
                ->whereNull('used_at')
                ->update([
                    'used_at' => now(),
                ]);

            // Simpan hash kode, bukan kode aslinya.
            WhatsappLinkCode::create([
                'user_id' => $user->id,
                'code_hash' => hash('sha256', $code),
                'expires_at' => now()->addMinutes(5),
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Kode penghubung WhatsApp berhasil dibuat.',
            'code' => $code,
            'expires_in' => 300,
        ]);
    }

    /**
     * POST /api/whatsapp/verify-link
     * Memverifikasi kode dari n8n dan menghubungkan nomor WhatsApp.
     */
    public function verify(Request $request): JsonResponse
    {
        // Verifikasi token komunikasi internal n8n-Laravel.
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

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'size:8',
                'regex:/^[A-Z0-9]{8}$/',
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^62[0-9]{8,13}$/',
            ],
        ]);

        $rateLimitKey = 'whatsapp-link-verify:' . hash(
            'sha256',
            $validated['code']
        );

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak percobaan. Silakan coba kembali dalam beberapa menit.',
                'retry_after' => RateLimiter::availableIn($rateLimitKey),
            ], 429);
        }

        RateLimiter::hit($rateLimitKey, 300);

        $codeHash = hash('sha256', $validated['code']);
        $phone = $validated['phone'];

        try {
            $result = DB::transaction(function () use ($codeHash, $phone) {
                $linkCode = WhatsappLinkCode::where('code_hash', $codeHash)
                    ->lockForUpdate()
                    ->first();

                if (!$linkCode) {
                    return [
                        'success' => false,
                        'status' => 404,
                        'message' => 'Kode penghubung tidak ditemukan.',
                    ];
                }

                if ($linkCode->used_at !== null) {
                    return [
                        'success' => false,
                        'status' => 409,
                        'message' => 'Kode penghubung sudah digunakan.',
                    ];
                }

                if ($linkCode->expires_at->isPast()) {
                    return [
                        'success' => false,
                        'status' => 410,
                        'message' => 'Kode penghubung sudah kedaluwarsa.',
                    ];
                }

                $user = User::whereKey($linkCode->user_id)
                    ->lockForUpdate()
                    ->first();

                if (!$user) {
                    return [
                        'success' => false,
                        'status' => 404,
                        'message' => 'Akun pengguna tidak ditemukan.',
                    ];
                }

                // Jika akun sudah terhubung.
                if ($user->wa_verified_at !== null) {
                    if ($user->no_wa === $phone) {
                        $linkCode->update([
                            'used_at' => now(),
                        ]);

                        $user->load('umkm');

                return [
                    'success' => true,
                    'message' => 'Nomor WhatsApp ini sudah terhubung dengan akun Anda.',
                    'umkm' => [
                        'nama_usaha' => $user->umkm?->nama_usaha,
                        'status_verifikasi' => $user->umkm?->status_verifikasi,
                    ],
                ];
                    }

                    return [
                        'success' => false,
                        'status' => 409,
                        'message' => 'Akun sudah terhubung dengan nomor WhatsApp lain.',
                    ];
                }

                // Cegah satu nomor digunakan oleh akun lain.
                $phoneAlreadyUsed = User::where('no_wa', $phone)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if ($phoneAlreadyUsed) {
                    return [
                        'success' => false,
                        'status' => 409,
                        'message' => 'Nomor WhatsApp sudah digunakan oleh akun lain.',
                    ];
                }

                // Hubungkan nomor ke akun pengguna.
                // Hubungkan nomor ke akun pengguna.
                $user->no_wa = $phone;
                $user->wa_verified_at = now();
                $user->save();

                // Ambil profil UMKM yang terhubung dengan akun.
                $user->load('umkm');

                // Tandai kode sebagai sudah digunakan.
                $linkCode->update([
                    'used_at' => now(),
                ]);

                return [
                'success' => true,
                'message' => 'Akun berhasil dihubungkan dengan WhatsApp.',
                'umkm' => [
                    'nama_usaha' => $user->umkm?->nama_usaha,
                    'status_verifikasi' => $user->umkm?->status_verifikasi,
                ],
            ];
                });
            } catch (QueryException $e) {
                // PostgreSQL: unique constraint violation.
                if (
                    $e->getCode() === '23505' &&
                    str_contains($e->getMessage(), 'users_no_wa_unique')
                ) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Nomor WhatsApp sudah digunakan oleh akun lain.',
                    ], 409);
                }

                throw $e;
            }

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
        'success' => true,
        'message' => $result['message'],
        'umkm' => $result['umkm'] ?? null,
        ]);
    }
}
