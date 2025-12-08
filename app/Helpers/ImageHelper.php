<?php

namespace App\Helpers;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\GdDriver;

class ImageHelper
{
    /**
     * Convert image to WebP format
     * 
     * @param $file
     * @param string $path
     * @return string
     */
    public static function convertToWebp($file, $path = 'products')
    {
        try {
            $manager = new ImageManager(new GdDriver());
            
            // Generate unique filename
            $filename = time() . '_' . uniqid() . '.webp';
            
            // Read the uploaded file
            $image = $manager->read($file);
            
            // Resize if needed (max width 1200px)
            if ($image->width() > 1200) {
                $image->scale(width: 1200);
            }
            
            // Encode to WebP with quality 85
            $encoded = $image->toWebp(85);
            
            // Store the file
            $fullPath = $path . '/' . $filename;
            \Storage::disk('public')->put($fullPath, (string) $encoded);
            
            return $fullPath;
        } catch (\Exception $e) {
            \Log::error('Image conversion failed: ' . $e->getMessage());
            // Fallback: store as regular image
            return $file->store($path, 'public');
        }
    }
}
