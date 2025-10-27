<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserFinances>
 */
class UserFinancesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id'      => $this->faker->numberBetween(),
            'balance' => $this->faker->randomFloat(2, 0, 10000, ),
        ];
    }
}
