<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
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
        $filename = $this->downloadProfilePicture($profile["picture"]);

        // Save to database
        AccountFacebook::create([
            'userfb'   => $profile["id"],
            'name'     => $profile["name"],
            'token'    => $token,
            'pictures' => $filename,
            'expired'  => now()->addDays(60), // estimated expiry
            'user_id'  => Auth::id(),
        ]);
    }

    /**
     * Download and store profile picture locally.
     */
    protected function downloadProfilePicture($url)
    {
        $contents = file_get_contents($url);
        $filename = 'fb_profile_' . uniqid() . '.jpg';
        $directory = public_path('images');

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
