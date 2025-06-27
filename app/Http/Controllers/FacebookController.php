<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FacebookController extends Controller
{
    public function uploadVideo(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'nullable|string|max:255',
        'description' => 'nullable|string|max:500',
        'video' => 'required|file|mimes:mp4,mov|max:51200', // 50MB max
    ], [
        'title.required' => 'The video title is required.',
        'title.max' => 'The title must not exceed 255 characters.',
        'description.max' => 'The description must not exceed 500 characters.',
        'video.required' => 'Please select a video file.',
        'video.mimes' => 'Only MP4 and MOV video formats are allowed.',
        'video.max' => 'The video size must not exceed 50MB.',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
        $video = $request->file('video');
        $videoPath = $video->getPathname();
        $videoName = $video->getClientOriginalName();

        $pageId = env('pageid');
        $accessToken = env('token');

        $response = Http::attach(
            'file', file_get_contents($videoPath), $videoName
        )->post("https://graph-video.facebook.com/v23.0/{$pageId}/videos", [
            'access_token' => $accessToken,
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ]);

        if ($response->successful()) {
            return response()->json(['message' => 'Video uploaded to Facebook successfully!']);
        } else {
            Log::error('Facebook API error: ' . json_encode($response->json()));
            return response()->json(['error' => 'Facebook API error: ' . json_encode($response->json())], 500);
        }
    } catch (\Exception $e) {
        Log::error('Upload error: ' . $e->getMessage());
        return response()->json(['error' => 'Upload failed: ' . $e->getMessage()], 500);
    }
}
public function uploadPhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // 10MB
            'caption' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $photo = $request->file('photo');
            $pageId = env('pageid');
            $accessToken = env('token');

            $response = Http::attach(
                'source', file_get_contents($photo->getRealPath()), $photo->getClientOriginalName()
            )->post("https://graph.facebook.com/v23.0/{$pageId}/photos", [
                'access_token' => $accessToken,
                'caption' => $request->caption,
            ]);

            if ($response->successful()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Photo uploaded successfully!'
                ]);
            } else {
                Log::error('Facebook API error: ' . json_encode($response->json()));
                return response()->json([
                    'status' => false,
                    'error' => 'Facebook API error.'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Upload exception: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'error' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
