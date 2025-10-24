<?php
class ImageOptimizer {
    
    public static function optimizeImage($source_path, $destination_path, $max_width = 1920, $max_height = 1080, $quality = 85) {
        if (!file_exists($source_path)) {
            return false;
        }
        
        $image_info = getimagesize($source_path);
        if (!$image_info) {
            return false;
        }
        
        $source_width = $image_info[0];
        $source_height = $image_info[1];
        $mime_type = $image_info['mime'];
        
        // Orijinal boyutlar maksimum boyutlardan küçükse, sadece kaliteyi optimize et
        if ($source_width <= $max_width && $source_height <= $max_height) {
            return self::compressImage($source_path, $destination_path, $quality);
        }
        
        // Yeni boyutları hesapla (aspect ratio korunarak)
        $ratio = min($max_width / $source_width, $max_height / $source_height);
        $new_width = intval($source_width * $ratio);
        $new_height = intval($source_height * $ratio);
        
        // Kaynak resmi yükle
        switch ($mime_type) {
            case 'image/jpeg':
                $source_image = imagecreatefromjpeg($source_path);
                break;
            case 'image/png':
                $source_image = imagecreatefrompng($source_path);
                break;
            case 'image/gif':
                $source_image = imagecreatefromgif($source_path);
                break;
            case 'image/webp':
                $source_image = imagecreatefromwebp($source_path);
                break;
            default:
                return false;
        }
        
        if (!$source_image) {
            return false;
        }
        
        // Yeni resim oluştur
        $new_image = imagecreatetruecolor($new_width, $new_height);
        
        // PNG ve GIF için şeffaflığı koru
        if ($mime_type === 'image/png' || $mime_type === 'image/gif') {
            imagealphablending($new_image, false);
            imagesavealpha($new_image, true);
            $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
            imagefilledrectangle($new_image, 0, 0, $new_width, $new_height, $transparent);
        }
        
        // Resmi yeniden boyutlandır
        imagecopyresampled($new_image, $source_image, 0, 0, 0, 0, $new_width, $new_height, $source_width, $source_height);
        
        // Resmi kaydet
        $result = false;
        switch ($mime_type) {
            case 'image/jpeg':
                $result = imagejpeg($new_image, $destination_path, $quality);
                break;
            case 'image/png':
                $result = imagepng($new_image, $destination_path, intval(9 - ($quality / 10)));
                break;
            case 'image/gif':
                $result = imagegif($new_image, $destination_path);
                break;
            case 'image/webp':
                $result = imagewebp($new_image, $destination_path, $quality);
                break;
        }
        
        // Belleği temizle
        imagedestroy($source_image);
        imagedestroy($new_image);
        
        return $result;
    }
    
    private static function compressImage($source_path, $destination_path, $quality) {
        $image_info = getimagesize($source_path);
        $mime_type = $image_info['mime'];
        
        switch ($mime_type) {
            case 'image/jpeg':
                $source_image = imagecreatefromjpeg($source_path);
                if ($source_image) {
                    $result = imagejpeg($source_image, $destination_path, $quality);
                    imagedestroy($source_image);
                    return $result;
                }
                break;
            case 'image/png':
                $source_image = imagecreatefrompng($source_path);
                if ($source_image) {
                    $result = imagepng($source_image, $destination_path, intval(9 - ($quality / 10)));
                    imagedestroy($source_image);
                    return $result;
                }
                break;
            case 'image/webp':
                $source_image = imagecreatefromwebp($source_path);
                if ($source_image) {
                    $result = imagewebp($source_image, $destination_path, $quality);
                    imagedestroy($source_image);
                    return $result;
                }
                break;
        }
        
        return false;
    }
    
    public static function createThumbnail($source_path, $destination_path, $width = 300, $height = 200, $quality = 80) {
        return self::optimizeImage($source_path, $destination_path, $width, $height, $quality);
    }
    
    public static function getImageInfo($path) {
        if (!file_exists($path)) {
            return false;
        }
        
        $image_info = getimagesize($path);
        if (!$image_info) {
            return false;
        }
        
        return [
            'width' => $image_info[0],
            'height' => $image_info[1],
            'mime' => $image_info['mime'],
            'size' => filesize($path),
            'size_formatted' => self::formatFileSize(filesize($path))
        ];
    }
    
    private static function formatFileSize($bytes) {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
?>
