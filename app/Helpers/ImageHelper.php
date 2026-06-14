<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    public static function uploadBase64($base64String, $folder = 'uploads')
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
            // Grab base64 data and extension
            $data = substr($base64String, strpos($base64String, ',') + 1);
            $ext = strtolower($type[1]); // png, jpg, jpeg, gif
            
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])) {
                throw new \Exception('Invalid image type.');
            }
            
            $data = base64_decode($data);
            if ($data === false) {
                throw new \Exception('Base64 decode failed.');
            }
            
            $filename = Str::random(20) . '.' . $ext;
            $path = "$folder/$filename";
            
            Storage::disk('public')->put($path, $data);
            
            // Return public URL path
            return Storage::disk('public')->url($path);
        }
        
        // If it is already a URL string, return it as-is
        return $base64String;
    }
}
