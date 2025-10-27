<?php

namespace Tests\Feature;

use Database\Factories\UserFinancesFactory;
use Tests\TestCase;

class WithdrawTest extends TestCase
{
    public function test_withdraw_success(): void
    {
        $user = UserFinancesFactory::new()->createOne(['balance' => 1000.00]);

        $response = $this->postJson('/api/withdraw', [
            'user_id' => $user->id,
            'amount'  => 200.00,
            'comment' => 'Покупка подписки',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'transaction_id',
                'new_balance',
            ])
            ->assertJson([
                'new_balance' => 800.00,
            ]);
    }

    public function test_withdraw_user_not_found(): void
    {
        $response = $this->postJson('/api/withdraw', [
            'user_id' => 999,
            'amount'  => 200.00,
            'comment' => 'Покупка подписки',
        ]);

        $response->assertStatus(404)
            ->assertJson(['error' => 'User not found']);
    }

    public function test_withdraw_insufficient_funds(): void
    {
        $user = UserFinancesFactory::new()->createOne(['balance' => 100.00]);

        $response = $this->postJson('/api/withdraw', [
            'user_id' => $user->id,
            'amount'  => 200.00,
            'comment' => 'Покупка подписки',
        ]);

        $response->assertStatus(409)
            ->assertJson(['error' => 'Insufficient funds']);
    }

    public function test_withdraw_validation_error(): void
    {
        $response = $this->postJson('/api/withdraw', [
            'user_id' => 0,
            'amount'  => 0,
            'comment' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['errors']);
    }

    public function test_withdraw_validation_error_if_amount_have_more_then_two_decimal_places(): void
    {
        $user = UserFinancesFactory::new()->createOne(['balance' => 1000.00]);

        $response = $this->postJson('/api/withdraw', [
            'user_id' => $user->id,
            'amount'  => 200.001,
            'comment' => 'Покупка подписки',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['errors']);
    }
}
