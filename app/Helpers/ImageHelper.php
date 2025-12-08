<?php

namespace App\Helpers;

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
            // Get file content
            $fileContent = file_get_contents($file->getRealPath());
            
            // Generate unique filename
            $filename = time() . '_' . uniqid() . '.webp';
            
            // Try to convert using ImageMagick or GD
            if (extension_loaded('imagick')) {
                // Use Imagick if available
                $image = new \Imagick();
                $image->readImageBlob($fileContent);
                $image->setImageFormat('webp');
                $image->setImageCompressionQuality(85);
                
                $fullPath = $path . '/' . $filename;
                \Storage::disk('public')->put($fullPath, $image->getImageBlob());
                
                return $fullPath;
            } elseif (extension_loaded('gd')) {
                // Use GD as fallback
                $sourceImage = imagecreatefromstring($fileContent);
                
                if ($sourceImage === false) {
                    throw new \Exception('Failed to create image from file');
                }
                
                // Get image dimensions
                $width = imagesx($sourceImage);
                $height = imagesy($sourceImage);
                
                // Resize if needed (max width 1200px)
                if ($width > 1200) {
                    $ratio = 1200 / $width;
                    $newHeight = (int)($height * $ratio);
                    $resizedImage = imagecreatetruecolor(1200, $newHeight);
                    imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, 1200, $newHeight, $width, $height);
                    $sourceImage = $resizedImage;
                }
                
                // Convert to WebP
                ob_start();
                imagewebp($sourceImage, null, 85);
                $webpContent = ob_get_clean();
                imagedestroy($sourceImage);
                
                $fullPath = $path . '/' . $filename;
                \Storage::disk('public')->put($fullPath, $webpContent);
                
                return $fullPath;
            } else {
                throw new \Exception('No image processing extension available (GD or Imagick)');
            }
        } catch (\Exception $e) {
            \Log::error('Image conversion failed: ' . $e->getMessage());
            // Fallback: store as regular image
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $fullPath = $path . '/' . $filename;
            \Storage::disk('public')->put($fullPath, file_get_contents($file->getRealPath()));
            return $fullPath;
        }
    }
}
