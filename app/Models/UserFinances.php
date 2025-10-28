<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property double $balance
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class UserFinances extends Model
{
    protected $fillable = [
        'id',
    ];

    protected $casts = [
        'balance' => 'double',
    ];

    /** @return HasMany<Transaction, $this> */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }
}
