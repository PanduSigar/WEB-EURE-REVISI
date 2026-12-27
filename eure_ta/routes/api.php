<?php

use App\Http\Controllers\Api\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle']);
