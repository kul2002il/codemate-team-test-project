<?php

namespace App\Models;

use Database\Factories\UserFinancesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property mixed $balance
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property mixed $use_factory
 *
 * @method static UserFinancesFactory<self> factory($count = null, $state = [])
 */
class UserFinances extends Model
{
    /** @use HasFactory<UserFinancesFactory> */
    use HasFactory;

    protected $fillable = [
        'id',
    ];

    /** @return HasMany<Transaction, $this> */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }
}
