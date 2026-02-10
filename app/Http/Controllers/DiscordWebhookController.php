<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DiscordWebhookController extends Controller
{
    public function memberJoined(Request $request)
    {
        $data = $request->only(['discord_id', 'username', 'joined_at']);

        // For now, just log. Later you can save to DB or trigger notifications.
        Log::info('Discord member joined', $data);

        return response()->json([
            'success' => true,
            'message' => 'Join event received',
        ]);
    }

    public function memberLeft(Request $request)
    {
        $data = $request->only(['discord_id', 'username', 'left_at']);

        // Log leave event (or save to DB, etc.)
        Log::info('Discord member left', $data);

        return response()->json([
            'success' => true,
            'message' => 'Leave event received',
        ]);
    }

    public function renderWelcome(Request $request)
    {
        $username = $request->input('username', 'Member');

        // Render Blade view to a string
        $message = view('discord.welcome', [
            'username' => $username,
        ])->render();

        return response()->json([
            'message' => $message,
        ]);
    }
}
