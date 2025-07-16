<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\AccountFacebook;
use App\Models\Pages;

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





    /**
     * Handle saving a new Facebook account using access token.
     */
    public function saveaccount()
    {
        $validated = request()->validate([
            "token" => "required|string"
        ]);

        try {
            $accountfb = $this->getUserProfile($validated["token"]) ;

            $this->getPages($validated["token"] , $accountfb);
            return redirect('account')->with('success', 'Facebook account saved successfully.');
        } catch (\Exception $e) {
            dd($e);
            return back()->withErrors($e->getMessage());
        }
    }

    /**
     * Fetch user profile from Facebook Graph API and save to DB.
     */
   public function getUserProfile($token)
{
    $response = Http::get("https://graph.facebook.com/v23.0/me", [
        'fields' => 'id,name,picture.height(100).width(100)',
        'access_token' => $token,
    ]);

    if ($response->failed()) {
        // Show the actual Facebook error message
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

    // Prevent duplicate
    $existing = AccountFacebook::where('userfb', $profile["id"])
        ->where('user_id', Auth::id())
        ->first();

    if ($existing) {
        return $existing->id;
    }

    // Download profile picture
    $filename = $this->downloadProfilePicture($profile["picture"], "images/profile");

    // Save to database
   $user = AccountFacebook::create([
        'userfb'   => $profile["id"],
        'name'     => $profile["name"],
        'token'    => $token,
        'pictures' => $filename,
        'expired'  => now()->addDays(60),
        'user_id'  => Auth::id()
    ]);

    return $user["id"];
}


public function getPages($token , $accountfb)
{      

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
            'relative_url' => "{$pageId}/picture?width=100&height=100&redirect=false"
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
  
    
  foreach ($batchData as $index => $responseItem) {
    if (isset($responseItem['body'])) {
        $pictureData = json_decode($responseItem['body'], true);
        $pictureUrl = $pictureData['data']['url'] ?? null;
        $picture = $this -> downloadProfilePicture($pictureUrl,"images/page");
        // Save to DB
        Pages::create([
            'name' => $data['data'][$index]['name'],
            'pageid' => $data['data'][$index]['id'],
            'token' => $data['data'][$index]['access_token'],
            'pictures' => $picture,
            'expired' => now()->addDays(60),
            'account_facebook_id' => $accountfb, // make sure $accountfb is set
        ]);
    }
}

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
