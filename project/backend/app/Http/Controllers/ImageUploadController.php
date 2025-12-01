<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ImageUploadController extends Controller
{
    /**
     * Handle image upload.
     */
    /**
 * Handle image upload with optimization.
 */
public function upload(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:20480',
    ]);

    if (!$request->hasFile('image')) {
        return response()->json(['error' => 'No image provided'], 400);
    }

    $file = $request->file('image');

    // --- IMAGE OPTIMIZATION (PERF-002 REQUIRED PART) ---
    // We use Intervention Image to resize + compress

    $image = \Intervention\Image\Facades\Image::make($file->getRealPath())->orientate();

    // Max dimensions required by the ticket
    $maxWidth  = 1200;
    $maxHeight = 1200;

    // Resize while keeping aspect ratio, no upscaling
    $image->resize($maxWidth, $maxHeight, function ($constraint) {
        $constraint->aspectRatio();
        $constraint->upsize();
    });

    // Always save as JPEG for better compression
    $encoded = $image->encode('jpg', 80);  // 80% quality = required compression

    // Save optimized image
    $filename = \Illuminate\Support\Str::random(20) . '.jpg';
    $path = 'images/' . $filename;

    \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string) $encoded);

    // Get optimized file size
    $finalSize = \Illuminate\Support\Facades\Storage::disk('public')->size($path);

    return response()->json([
        'message' => 'Image uploaded and optimized successfully',
        'path'    => $path,
        'url'     => '/storage/' . $path,
        'size'    => $finalSize,       
        'width'   => $image->width(),
        'height'  => $image->height(),
    ], 201);
}



    /**
     * Delete an uploaded image.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $path = $request->input('path');

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return response()->json(['message' => 'Image deleted successfully']);
        }

        return response()->json(['error' => 'Image not found'], 404);
    }
}

