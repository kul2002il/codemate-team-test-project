<?php

namespace Tests\Feature;

use Database\Factories\UserFinancesFactory;
use Tests\TestCase;

class TransferTest extends TestCase
{
    public function test_transfer_success(): void
    {
        $fromUser = UserFinancesFactory::new()->createOne(['balance' => 1000.00]);
        $toUser = UserFinancesFactory::new()->createOne(['balance' => 500.00]);

        $response = $this->postJson('/api/transfer', [
            'from_user_id' => $fromUser->id,
            'to_user_id'   => $toUser->id,
            'amount'       => 150.00,
            'comment'      => 'Перевод другу',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'from_user_balance',
                'to_user_balance',
            ])
            ->assertExactJson([
                'from_user_id'      => $fromUser->id,
                'from_user_balance' => 850.00,
                'to_user_id'        => $toUser->id,
                'to_user_balance'   => 650.00,
            ]);
    }

    public function test_transfer_to_new_user(): void
    {
        $fromUser = UserFinancesFactory::new()->createOne(['balance' => 1000.00]);

        $response = $this->postJson('/api/transfer', [
            'from_user_id' => $fromUser->id,
            'to_user_id'   => 999,
            'amount'       => 150.00,
            'comment'      => 'Перевод новому пользователю',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('user_finances', [
            'id'      => 999,
            'balance' => 150,
        ]);
    }

    public function test_transfer_insufficient_funds(): void
    {
        $fromUser = UserFinancesFactory::new()->createOne(['balance' => 100.00]);
        $toUser = UserFinancesFactory::new()->createOne();

        $response = $this->postJson('/api/transfer', [
            'from_user_id' => $fromUser->id,
            'to_user_id'   => $toUser->id,
            'amount'       => 200.00,
            'comment'      => 'Перевод',
        ]);

        $response->assertStatus(409)
            ->assertExactJson(['error' => 'Insufficient funds']);
    }

    public function test_transfer_from_user_not_found(): void
    {
        $toUser = UserFinancesFactory::new()->createOne();

        $response = $this->postJson('/api/transfer', [
            'from_user_id' => 999,
            'to_user_id'   => $toUser->id,
            'amount'       => 200.00,
            'comment'      => 'Перевод',
        ]);

        $response->assertStatus(404)
            ->assertExactJson(['error' => 'From user not found']);
    }

    public function test_transfer_same_user(): void
    {
        $user = UserFinancesFactory::new()->createOne();

        $response = $this->postJson('/api/transfer', [
            'from_user_id' => $user->id,
            'to_user_id'   => $user->id,
            'amount'       => 200.00,
            'comment'      => 'Перевод',
        ]);

        $response->assertStatus(422)
            ->assertExactJson([
                'message' => 'The to user id field and from user id must be different.',
                'errors'  => [
                    'to_user_id' => ['The to user id field and from user id must be different.'],
                ],
            ]);
    }

    public function test_transfer_validation_error(): void
    {
        $response = $this->postJson('/api/transfer', [
            'from_user_id' => 0,
            'to_user_id'   => 0,
            'amount'       => 0,
            'comment'      => '',
        ]);

        $response->assertStatus(422)
            ->assertExactJson([
                'message' => 'The from user id field must be at least 1. (and 4 more errors)',
                'errors'  => [
                    'from_user_id' => ['The from user id field must be at least 1.'],
                    'to_user_id'   => [
                        'The to user id field must be at least 1.',
                        'The to user id field and from user id must be different.'
                    ],
                    'amount'  => ['The amount field must be at least 0.01.'],
                    'comment' => ['The comment field is required.'],
                ],
            ]);
    }

    public function test_transfer_validation_error_if_amount_have_more_then_two_decimal_places(): void
    {
        $fromUser = UserFinancesFactory::new()->createOne(['balance' => 1000.00]);
        $toUser = UserFinancesFactory::new()->createOne(['balance' => 500.00]);

        $response = $this->postJson('/api/transfer', [
            'from_user_id' => $fromUser->id,
            'to_user_id'   => $toUser->id,
            'amount'       => 150.001,
            'comment'      => 'Перевод другу',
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
