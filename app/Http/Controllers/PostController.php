<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    public function postText(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'caption' => 'required|string|max:1000',
            'link' => 'nullable|url|max:2048',
        ]);

        $caption = $validated['caption'];
        $link = $validated['link'] ?? null;

        $pageId = env('pageid');
        $accessToken = env('token');

        try {
            $url = "https://graph.facebook.com/v23.0/{$pageId}/feed";

            $payload = [
                'message' => $caption,
                'access_token' => $accessToken,
            ];

            if ($link) {
                $payload['link'] = $link;
            }

            $response = Http::post($url, $payload);

            if ($response->successful()) {
                return back()->with('success', 'Text post published successfully!');
            } else {
                $error = $response->json();
                return back()->withInput()->with('error', '❌ Facebook API Error: ');
            }
        } catch (\Exception $e) {
            Log::error('Text Post Error: ' . $e->getMessage());
            return back()->withInput()->with('error', '❌ An error occurred: ' . $e->getMessage());
        }
    }
}
