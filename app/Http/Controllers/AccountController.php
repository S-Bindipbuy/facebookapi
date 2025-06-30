<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class AccountController extends Controller
{

    public function getPage()
    {
        $userToken = request()->query('token');
        $response = Http::get("https://graph.facebook.com/me/accounts", [
            'access_token' => $userToken
        ]);

        $data = $response->json();

        if (isset($data['error'])) {
            return response()->json([
                'status' => 'error',
                'message' => $data['error']['message'] ?? 'Unknown error',
                'code' => $data['error']['code'] ?? 0
            ], 400);
        }

        $pages = collect($data['data'] ?? [])->map(function ($page) use ($userToken) {
            $pictureResponse = Http::get("https://graph.facebook.com/{$page['id']}/picture", [
                'access_token' => $userToken,
                'redirect' => 'false',
                'type' => 'square'
            ]);

            $pictureData = $pictureResponse->json();

            return [
                'id' => $page['id'] ?? null,
                'name' => $page['name'] ?? null,
                'picture_url' => $pictureData['data']['url'] ?? null,
            ];
        });

        $this->saveSelectedPage($data, $userToken);

        return response()->json([
            'status' => 'success',
            'pages' => $pages
        ]);
    }

    public function saveSelectedPage($data, $userToken): void
    {
        $cleanPages = collect($data['data'] ?? [])->map(function ($page) use ($userToken) {
            $pictureResponse = Http::get("https://graph.facebook.com/{$page['id']}/picture", [
                'access_token' => $userToken,
                'redirect' => 'false',
                'type' => 'square'
            ]);

            $pictureData = $pictureResponse->json();

            return [
                'page_id' => $page['id'] ?? null,
                'page_name' => $page['name'] ?? null,
                'page_token' => $page['access_token'] ?? null,
            ];
        })->toArray();

        session(['Pages' => $cleanPages]);
    }
}
