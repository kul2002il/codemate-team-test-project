<?php

use App\Http\Controllers\BalanceController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\WithdrawController;
use Illuminate\Support\Facades\Route;

Route::post('/deposit', DepositController::class);
Route::post('/withdraw', WithdrawController::class);
Route::post('/transfer', TransferController::class);
Route::get('/balance/{user_id}', BalanceController::class);
