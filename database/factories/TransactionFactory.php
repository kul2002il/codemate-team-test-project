<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => UserFinancesFactory::class,
            'amount'  => $this->faker->randomFloat(2, -1000, 1000),
            'status'  => $this->faker->randomElement([
                Transaction::STATUS_DEPOSIT,
                Transaction::STATUS_WITHDRAW,
                Transaction::STATUS_TRANSFER_IN,
                Transaction::STATUS_TRANSFER_OUT,
            ]),
            'comment' => $this->faker->sentence(),
        ];
    }
}
