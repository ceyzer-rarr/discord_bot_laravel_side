<?php

use App\Http\Controllers\DiscordWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/discord/member-joined', [DiscordWebhookController::class, 'memberJoined']);
Route::post('/discord/member-left',   [DiscordWebhookController::class, 'memberLeft']);
Route::post('/discord/render-welcome', [DiscordWebhookController::class, 'renderWelcome']);
