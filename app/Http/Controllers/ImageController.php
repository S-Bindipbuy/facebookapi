<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\image;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
public function showimage()
{
    $images = image::latest()->get();
    return view('Pagepost.addimage', ["showimage" => $images]);
}

    public function upload(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|max:5120', // max 5MB
        ]);

        $uploadedImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('public/images');
                $filename = basename($path);

                $image = image::create(['filename' => $filename]);

                $uploadedImages[] = [
                    'id' => $image->id,
                    'url' => Storage::url($path),
                ];
            }
        }

        return response()->json(['uploaded' => $uploadedImages]);
    }
}
