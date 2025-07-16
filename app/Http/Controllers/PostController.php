<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountFacebook;
use App\Models\Pages;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
public function getpage($id){
    $pages = AccountFacebook::find($id)->getpages;

    return response()->json($pages);


}    
public function postphoto(){
    $getuser = Auth::user()->getfbaccount()->with("getpages")->get();

     $getpage = $getuser ->flatMap->getpages;
     return view("Postpage.postphoto",[

        'getuser' => $getuser,
        'getpage' => $getpage,
     ]);
}
public function posttext(){
    $getuser = Auth::user()->getfbaccount()->with("getpages")->get();

     $getpage = $getuser ->flatMap->getpages;
     return view("Postpage.textpost",[

        'getuser' => $getuser,
        'getpage' => $getpage,
     ]);
}

public function postvideo(){
    $getuser = Auth::user()->getfbaccount()->with("getpages")->get();

     $getpage = $getuser ->flatMap->getpages;
     return view("Postpage.postvideo",[

        'getuser' => $getuser,
        'getpage' => $getpage,
     ]);
}
public function uploadvideo(Request $request)
{
    $request->validate([
        'page_id' => 'required',
        'videos.*' => 'required|file|mimetypes:video/mp4',
        'titles.*' => 'nullable|string|max:255',
        'descriptions.*' => 'nullable|string',
    ]);

    $page = Pages::find($request->page_id);
    if (!$page || !$page->token) {
        return response()->json(['success' => false, 'message' => 'Page access token not found.']);
    }

    $accessToken = $page->token;
    $pageId = $page->pageid;
    $successList = [];

    foreach ($request->file('videos') as $index => $video) {
        $title = $request->titles[$index] ?? '';
        $description = $request->descriptions[$index] ?? '';

        try {
            // Save to temp file
            $tempPath = $video->store('temp_videos');
            $fullPath = storage_path("app/{$tempPath}");

            if (!file_exists($fullPath)) {
                \Log::error("File not found: {$fullPath}");
                return response()->json([
                    'success' => false,
                    'message' => "File not found on server.",
                ], 500);
            }

            // Send to Facebook API
            $response = Http::attach(
                'source', file_get_contents($fullPath), $video->getClientOriginalName()
            )->post("https://graph.facebook.com/v23.0/{$pageId}/videos", [
                'access_token' => $accessToken,
                'title' => $title,
                'description' => $description,
            ]);

            // Delete temp file
            Storage::delete($tempPath);

            if ($response->successful()) {
                $successList[] = $response->json();
            } else {
                \Log::error('FB Upload Error: ' . $response->body());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload video to Facebook.',
                    'error' => $response->body(),
                ], 500);
            }
        } catch (\Exception $e) {
            \Log::error("Exception during video upload: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Exception occurred during upload.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'All videos posted.',
        'data' => $successList
    ]);
}
}
