<?php

namespace App\Http\Controllers\Api\Buyer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordSetupController extends Controller
{
    /**
     * POST /api/buyer/set-password
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $buyer = User::where('email', $validated['email'])->first();
        if (!$buyer || !$buyer->hasRole('buyer')) {
            return response()->json([
                'success' => false,
                'message' => 'Link pengaturan password tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        $status = Password::reset(
            $validated,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'status' => 'aktif',
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json([
                'success' => false,
                'message' => 'Link pengaturan password tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diatur. Silakan masuk dengan password baru.',
        ]);
    }
}
