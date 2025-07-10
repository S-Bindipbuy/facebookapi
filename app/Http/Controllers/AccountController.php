<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\AccountFacebook;

class AccountController extends Controller
{
    /**
     * Show all linked Facebook accounts for the authenticated user.
     */
    public function index()
    {
        $userprofile = Auth::user()->getfbaccount;
        return view('Postpage.account', ["profileshow" => $userprofile]);
    }

    public function showaccount(){
        $userprofile = Auth::user()->getfbaccount;
        return view('Postpage.textpost', ["showaccount" => $userprofile]);
    }

    /**
     * Handle saving a new Facebook account using access token.
     */
    public function saveaccount()
    {
        $validated = request()->validate([
            "token" => "required|string"
        ]);

        try {
            $this->getUserProfile($validated["token"]);
            $this->getPages($validated["token"]);
            return redirect('account')->with('success', 'Facebook account saved successfully.');
        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage());
        }
    }

    /**
     * Fetch user profile from Facebook Graph API and save to DB.
     */
    public function getUserProfile($token)
    {
        // Call Facebook Graph API
        $response = Http::get("https://graph.facebook.com/v23.0/me", [
            'fields' => 'id,name,picture.height(100).width(100)',
            'access_token' => $token,
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to retrieve user profile from Facebook.');
        }

        $data = $response->json();

        $profile = [
            'id' => $data['id'] ?? null,
            'name' => $data['name'] ?? null,
            'picture' => $data['picture']['data']['url'] ?? null,
        ];

        if (!$profile['id'] || !$profile['name'] || !$profile['picture']) {
            throw new \Exception('Incomplete data returned from Facebook.');
        }

        // Prevent duplicate account for the same user
        $existing = AccountFacebook::where('userfb', $profile["id"])
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            throw new \Exception('This Facebook account is already added.');
        }

        // Download profile picture
        $filename = $this->downloadProfilePicture($profile["picture"], "images/profile");

        // Save to database
        AccountFacebook::create([
            'userfb'   => $profile["id"],
            'name'     => $profile["name"],
            'token'    => $token,
            'pictures' => $filename,
            'expired'  => now()->addDays(60),
            'user_id'  => Auth::id()
        ]);
    }

    public function getPages($token) {
        $response = Http::get("https://graph.facebook.com/v23.0/me/accounts", [
            'access_token' => $token
        ]);

        if ($response->failed()) {
            return null;
        }

        $data = $response->json();
        $batchRequests = [];

        foreach ($data['data'] as $page) {
            $pageId = $page['id'];
            $batchRequests[] = [
                'method' => 'GET',
                'relative_url' => "{$pageId}/picture?width=100&height=100"
            ];
        }

        $batchResponse = Http::post("https://graph.facebook.com", [
            'access_token' => $token,
            'batch' => json_encode($batchRequests)
        ]);

        if ($batchResponse->failed()) {
            return null;
        }

        $batchData = $batchResponse->json();
        $pagesWithPictures = [];

        foreach ($batchData as $index => $responseItem) {
            if (isset($responseItem['body'])) {
                $pictureUrl = json_decode($responseItem['body'], true);
                $picture = $this -> downloadProfilePicture($pictureUrl, "images/pages");
                $pagesWithPictures[] = [
                    'page_id' => $data['data'][$index]['id'],
                    'picture_url' => $pictureUrl['data']['url'] ?? null
                ];
            }
        }

        return $pagesWithPictures;
    }


    /**
     * Download and store profile picture locally.
     */
    protected function downloadProfilePicture($url, $directory_path)
    {
        $contents = file_get_contents($url);
        $filename = 'fb_profile_' . uniqid() . '.jpg';
        $directory = public_path($directory_path);

        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        $path = $directory . '/' . $filename;
        file_put_contents($path, $contents);

        return $filename;
    }

    /**
     * Delete a Facebook account entry by ID.
     */
    public function deleteaccount()
    {
        $account = AccountFacebook::findOrFail(request()->id);

        // Optional: delete local image
        $imagePath = public_path('images/' . $account->pictures);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $account->delete();
        return redirect("account")->with('success', 'Facebook account deleted.');
    }
}
