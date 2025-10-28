<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\UserFinances;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from_user_id' => 'required|integer|min:1',
            'to_user_id'   => 'required|integer|min:1|different:from_user_id',
            'amount'       => 'required|numeric|min:0.01|regex:/^\d+(\.\d{1,2})?$/',
            'comment'      => 'required|string|max:255',
        ]);

        return DB::transaction(function () use ($validated) {
            /** @var UserFinances|null $fromUser */
            $fromUser = UserFinances::query()->find($validated['from_user_id']);
            /** @var UserFinances|null $toUser */
            $toUser = UserFinances::query()->find($validated['to_user_id']);

            if (!$fromUser) {
                return response()->json(['error' => 'From user not found'], 404);
            }

            if (!$toUser) {
                $toUser = UserFinances::query()->create(['id' => $validated['to_user_id']]);
            }

            if ($fromUser->balance < $validated['amount']) {
                return response()->json(['error' => 'Insufficient funds'], 409);
            }

            $fromUser->balance -= $validated['amount'];
            $fromUser->save();

            $toUser->balance += $validated['amount'];
            $toUser->save();

            Transaction::query()->create([
                'user_id' => $validated['from_user_id'],
                'amount'  => -$validated['amount'],
                'status'  => Transaction::STATUS_TRANSFER_OUT,
                'comment' => $validated['comment'],
            ]);

            Transaction::query()->create([
                'user_id' => $validated['to_user_id'],
                'amount'  => $validated['amount'],
                'status'  => Transaction::STATUS_TRANSFER_IN,
                'comment' => $validated['comment'],
            ]);

            return response()->json([
                'from_user_id'      => $fromUser->id,
                'from_user_balance' => $fromUser->balance,
                'to_user_id'        => $toUser->id,
                'to_user_balance'   => $toUser->balance,
            ]);
        });
    }
}
