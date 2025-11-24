<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SubscriptionController;

Route::apiResource('users', UserController::class);
Route::apiResource('subscriptions', SubscriptionController::class);

Route::get('subscriptions/filter', [SubscriptionController::class, 'filter']);

Route::post('subscribe', [SubscriptionController::class, 'subscribe']);
