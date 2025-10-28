<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\UserFinances;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepositController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|min:1',
            'amount'  => 'required|numeric|min:0.01|regex:/^\d+(\.\d{1,2})?$/',
            'comment' => 'required|string|max:255',
        ]);

        return DB::transaction(function () use ($validated) {
            $userFinances = UserFinances::query()->firstOrNew(
                ['id' => $validated['user_id']],
                ['balance' => 0],
            );

            $userFinances->balance += $validated['amount'];
            $userFinances->save();

            $transaction = Transaction::query()->create([
                'user_id' => $validated['user_id'],
                'amount'  => $validated['amount'],
                'status'  => Transaction::STATUS_DEPOSIT,
                'comment' => $validated['comment'],
            ]);

            return response()->json([
                'user_id'        => $userFinances->id,
                'transaction_id' => $transaction->id,
                'new_balance'    => $userFinances->balance,
            ]);
        });
    }
}
