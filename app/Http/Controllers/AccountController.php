<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class AccountController extends Controller
{
     public function getPage($userToken)
    {
        $response = Http::get("https://graph.facebook.com/me/accounts", [
            'access_token' => $userToken
        ]);

        $data = $response->json();

        // Check if error exists
        if (isset($data['error'])) {
            return response()->json([
                'status' => 'error',
                'message' => $data['error']['message'] ?? 'Unknown error',
                'code' => $data['error']['code'] ?? 0
            ], 400);
        }
        // If success, return pages
        return response()->json([
            'status' => 'success',
            'pages' => $data['data'] ?? []
        ]);
    }
    public function saveSelectedPage($pageId , $pageToken)
{

    // Store temporarily in Laravel session
    session([
        'selected_page_id' => $pageId,
        'selected_page_token' => $pageToken
    ]);

    return redirect()->back()->with('success', 'Page selected and token saved temporarily.');
}

}
