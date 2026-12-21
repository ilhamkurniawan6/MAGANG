<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminBuyerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function __construct(
        protected AdminBuyerService $buyerService
    ) {}

    /**
     * GET /api/admin/buyers
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->buyerService->getBuyers(),
        ]);
    }

    /**
     * POST /api/admin/buyers
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'no_wa' => 'nullable|string|max:30',
        ]);

        $buyer = $this->buyerService->createBuyer($validated);

        return response()->json([
            'success' => true,
            'message' => 'Akun Buyer dibuat. Link pengaturan password telah dikirim ke email Buyer.',
            'data' => $buyer,
        ], 201);
    }
}
