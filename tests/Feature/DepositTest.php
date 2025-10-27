<?php

namespace Tests\Feature;

use App\Models\UserFinances;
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

        $response->assertStatus(200);

        $user = UserFinances::find(999);
        $this->assertEquals(100.00, $user->balance);
    }

    public function test_deposit_validation_error(): void
    {
        $response = $this->postJson('/api/deposit', [
            'user_id' => 0,
            'amount'  => 0,
            'comment' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['errors']);
    }

    public function test_deposit_validation_error_if_amount_have_more_then_two_decimal_places(): void
    {
        $response = $this->postJson('/api/deposit', [
            'user_id' => 1,
            'amount'  => 1.234,
            'comment' => 'Error transaction',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['errors']);
    }
}
