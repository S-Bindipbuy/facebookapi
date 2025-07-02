<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DownloadController extends Controller
{
    public function downloadProfilePicture()
    {
        // URL from Facebook Graph API (replace with actual dynamic URL if needed)
        $imageUrl = "https://platform-lookaside.fbsbx.com/platform/profilepic/?asid=122109779534919475&height=50&width=50&ext=1754038919&hash=AT-hk85rrngOJrUYzz8t48dO";

        // Try to download image
        $imageData = @file_get_contents($imageUrl);
        if ($imageData === false) {
            return response()->json(['error' => 'Failed to download image'], 400);
        }

        // Prepare save directory
        $saveDir = public_path('images');
        if (!File::exists($saveDir)) {
            File::makeDirectory($saveDir, 0777, true);
        }

        // Create unique filename
        $filename = 'fb_profile_' . Str::random(10) . '.jpg';
        $fullPath = $saveDir . '/' . $filename;

        // Save image
        if (file_put_contents($fullPath, $imageData) === false) {
            return response()->json(['error' => 'Failed to save image'], 500);
        }

        // Return success response
        return response()->json([
            'message' => 'Image downloaded successfully',
            'file_path' => asset('images/' . $filename)
        ]);
    }
}
