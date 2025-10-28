<?php

namespace Tests\Feature;

use Database\Factories\UserFinancesFactory;
use Tests\TestCase;

class DepositTest extends TestCase
{
    public function test_deposit_to_existing_user(): void
    {
        $user = UserFinancesFactory::new()->createOne();

        $response = $this->postJson('/api/deposit', [
            'user_id' => $user->id,
            'amount'  => 500.00,
            'comment' => 'Пополнение через карту',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'transaction_id',
                'new_balance',
            ])
            ->assertJson([
                'new_balance' => $user->balance + 500.00,
            ]);
    }

    public function test_deposit_to_new_user(): void
    {
        $response = $this->postJson('/api/deposit', [
            'user_id' => 999,
            'amount'  => 100.00,
            'comment' => 'Первое пополнение',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'transaction_id',
                'new_balance',
            ])
            ->assertJson([
                'new_balance' => 100,
            ]);

        $this->assertDatabaseHas('user_finances', [
            'id'      => 999,
            'balance' => 100,
        ]);
    }

    public function test_deposit_validation_error(): void
    {
        $response = $this->postJson('/api/deposit', [
            'user_id' => 0,
            'amount'  => 0,
            'comment' => '',
        ]);

        $response->assertStatus(422)
            ->assertExactJson([
                'message' => 'The user id field must be at least 1. (and 2 more errors)',
                'errors'  => [
                    'amount'  => ['The amount field must be at least 0.01.'],
                    'comment' => ['The comment field is required.'],
                    'user_id' => ['The user id field must be at least 1.'],
                ],
            ]);
    }

    public function test_deposit_validation_error_if_amount_have_more_then_two_decimal_places(): void
    {
        $response = $this->postJson('/api/deposit', [
            'user_id' => 1,
            'amount'  => 1.234,
            'comment' => 'Error transaction',
        ]);

        $response->assertStatus(422)
            ->assertExactJson([
                'message' => 'The amount field format is invalid.',
                'errors'  => [
                    'amount' => ['The amount field format is invalid.'],
                ],
            ]);
    }
}
