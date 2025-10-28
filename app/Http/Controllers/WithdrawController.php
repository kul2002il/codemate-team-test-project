<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\UserFinances;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|min:1',
            'amount'  => 'required|numeric|min:0.01|regex:/^\d+(\.\d{1,2})?$/',
            'comment' => 'required|string|max:255',
        ]);

        return DB::transaction(function () use ($validated) {
            /** @var UserFinances|null $userFinances */
            $userFinances = UserFinances::query()->find($validated['user_id']);

            if (!$userFinances) {
                return response()->json(['error' => 'User not found'], 404);
            }

            if ($userFinances->balance < $validated['amount']) {
                return response()->json(['error' => 'Insufficient funds'], 409);
            }

            $userFinances->balance -= $validated['amount'];
            $userFinances->save();

            $transaction = Transaction::query()->create([
                'user_id' => $validated['user_id'],
                'amount'  => -$validated['amount'],
                'status'  => Transaction::STATUS_WITHDRAW,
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
