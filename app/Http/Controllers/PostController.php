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
            'page_id' => 'required|exists:pages,id',
            'videos.*' => 'required|file|mimetypes:video/mp4|max:51200', // 50MB max
            'titles.*' => 'nullable|string|max:255',
            'descriptions.*' => 'nullable|string|max:1000',
        ]);

        $page = Pages::find($request->page_id);

        if (!$page || !$page->token) {
            return response()->json([
                'success' => false,
                'message' => 'Page access token not found.',
            ], 404);
        }

        $accessToken = $page->token;
        $pageId = $page->pageid;
        $successList = [];
        $storevideo = storage_path("app/temp_videos");
        if(!is_dir($storevideo)){
            mkdir($storevideo,0775,true);
        }
        foreach ($request->file('videos') as $index => $video) {
            $title = $request->input("titles.$index") ?? $video->getClientOriginalName();
            $description = $request->input("descriptions.$index") ?? '';

            try {
                // Save temporarily
                $filename = $video -> getClientOriginalName();
                $tempPath = $video->move(storage_path("app/temp_videos/", $filename));
                $fullPath = storage_path("app/{$tempPath}");

                if (!file_exists($fullPath)) {
                    \Log::error("File not found: {$fullPath}");
                    continue;
                }

                // Upload to Facebook
                $response = Http::attach(
                    'source',
                    file_get_contents($fullPath),
                    $video->getClientOriginalName()
                )->post("https://graph.facebook.com/v23.0/{$pageId}/videos", [
                    'access_token' => $accessToken,
                    'title' => $title,
                    'description' => $description,
                ]);

                Storage::delete($tempPath);

                // $successList[] = 8;
                if ($response->successful()) {
                    $successList[] = $response->json();
                } else {
                    \Log::error('FB Upload Error: ' . $response->body());
                }
            } catch (\Exception $e) {
                \Log::error("Exception during video upload: " . $e->getMessage());
            }
        }

        if (empty($successList)) {
            return response()->json([
                'success' => false,
                'message' => 'No videos were successfully uploaded.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Videos uploaded successfully.',
            'data' => $successList,
        ]);
    }
}
