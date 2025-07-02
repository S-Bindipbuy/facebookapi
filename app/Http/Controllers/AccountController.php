<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\AccountFacebook;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{

    public function getPage($id)
    {
        
        $userToken = Auth::user()->getfbaccount -> find($id);
        if(!isset($userToken)){
            return [$id=>[]];
        }
        $response = Http::get("https://graph.facebook.com/me/accounts", [
            'access_token' => $userToken ->token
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
        return [$id=>$pages];
    }
    public function getallpage(){
        $alluser = Auth::user()->getfbaccount;
        if(!isset($alluser)){
        return view("Postpage.account",['pages'=>[],'usersaccount'=>[]]);
        }
        $pages = [];
        $profiles =[];
        foreach($alluser as $user){
            $profiles[]= $this->getuserprofile($user);
           $pages[] = $this->getPage($user->id);
        }
        return view("Postpage.account",['pages'=>$pages,'usersaccount'=>$profiles]);
    }
    public function saveaccount(){
        
    }
    public function getuserprofile($user){
        $accounts=Http::get("https://graph.facebook.com/v23.0/me?fields=id,name",[
            'access_token' => $user -> token,
        ]);
        $profile=Http::get("https://graph.facebook.com/v23.0/{$accounts['id']}/picture",[
             'access_token' => $user -> token,
                'redirect' => 'false',
                'type' => 'square'
        ]);
              $pictureData = $profile->json();
               return [
                'profile_id' => $user['id'] ?? null,
                'profile_name' => $accounts['name'] ?? null,
                'picture_url' => $pictureData['data']['url'] ?? null,
            ];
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

    public function tokenstore(Request $tokenstore){
        $accounts = $tokenstore -> token;
        $data = new AccountFacebook();
        $data -> token = $accounts;
        $data -> user_id = Auth::user() -> id;
        $data -> save();
        return redirect('account');
    }
    public function deleteaccount(){
        $userid = request()->id;
        AccountFacebook::find($userid)->delete();
        return redirect("account");
    }

}
