<?php

namespace App\Models;

use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property mixed $user_id
 * @property mixed $amount
 * @property string $status
 * @property string $comment
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property mixed $use_factory
 *
 * @method static TransactionFactory<self> factory($count = null, $state = [])
 */
class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;
    public const STATUS_DEPOSIT = 'deposit';
    public const STATUS_WITHDRAW = 'withdraw';
    public const STATUS_TRANSFER_IN = 'transfer_in';
    public const STATUS_TRANSFER_OUT = 'transfer_out';

    protected $fillable = [
        'user_id',
        'amount',
        'status',
        'comment',
    ];

    /** @return BelongsTo<UserFinances, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(UserFinances::class, 'user_id');
    }
}
