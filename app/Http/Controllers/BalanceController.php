<?php

namespace App\Http\Controllers;

use App\Models\UserFinances;
use Illuminate\Http\JsonResponse;

class BalanceController extends Controller
{
    public function __invoke(int $user_id): JsonResponse
    {
        $userFinances = UserFinances::find($user_id);

        if (!$userFinances) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json([
            'user_id' => $userFinances->id,
            'balance' => $userFinances->balance,
        ]);
    }
}
