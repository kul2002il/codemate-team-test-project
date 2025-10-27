<?php

namespace Tests\Feature;

use Database\Factories\UserFinancesFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BalanceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_get_balance_success(): void
    {
        $user = UserFinancesFactory::new()->createOne(['balance' => 350.00]);

        $response = $this->getJson("/api/balance/{$user->id}");

        $response->assertStatus(200)
            ->assertJson([
                'user_id' => $user->id,
                'balance' => 350.00,
            ]);
    }

    public function test_get_balance_user_not_found(): void
    {
        $response = $this->getJson('/api/balance/999');

        $response->assertStatus(404)
            ->assertJson(['error' => 'User not found']);
    }
}
