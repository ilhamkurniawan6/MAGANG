<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use App\Notifications\BuyerPasswordSetupNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AdminBuyerService
{
    public function getBuyers(): Collection
    {
        return User::with('role')
            ->whereHas('role', fn ($query) => $query->where('nama_role', 'buyer'))
            ->latest()
            ->get();
    }

    public function createBuyer(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $buyerRole = Role::where('nama_role', 'buyer')->firstOrFail();

            $buyer = User::create([
                'role_id' => $buyerRole->id,
                'nama' => $data['nama'],
                'email' => $data['email'],
                'no_wa' => $data['no_wa'] ?? null,
                'password' => Str::random(64),
                'status' => 'nonaktif',
            ]);

            $token = Password::broker()->createToken($buyer);
            $buyer->notify(new BuyerPasswordSetupNotification($token));

            return $buyer->load('role');
        });
    }
}
