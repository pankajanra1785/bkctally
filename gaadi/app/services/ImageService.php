<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/helpers.php';

/**
 * Image resize / WebP conversion for Phase-1 hosting policy.
 */
class ImageService
{
    public static function maxEdge(): int
    {
        return (int) (config('image_max_edge', 1280) ?: 1280);
    }

    public static function thumbEdge(): int
    {
        return (int) (config('image_thumb_edge', 480) ?: 480);
    }

    public static function maxPhotosPerVehicle(): int
    {
        return (int) (config('max_photos_per_vehicle', 30) ?: 30);
    }

    public static function maxUploadBytes(): int
    {
        return (int) (config('image_max_upload_bytes', 8 * 1024 * 1024) ?: 8 * 1024 * 1024);
    }

    public static function jpegQuality(): int
    {
        return (int) (config('image_jpeg_quality', 82) ?: 82);
    }

    /**
     * Process uploaded image into full + thumb files on local disk (tmp paths).
     * Returns [fullLocalPath, thumbLocalPath, ext] or null.
     */
    public static function processUpload(array $file): ?array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (($file['size'] ?? 0) > self::maxUploadBytes()) {
            return null;
        }
        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_file($tmp)) {
            return null;
        }
        if (!function_exists('imagecreatefromstring')) {
            // GD missing — copy as-is
            $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION)) ?: 'jpg';
            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }
            $full = sys_get_temp_dir() . '/ap_full_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $thumb = sys_get_temp_dir() . '/ap_th_' . bin2hex(random_bytes(6)) . '.' . $ext;
            if (!@copy($tmp, $full)) {
                return null;
            }
            @copy($tmp, $thumb);
            return [$full, $thumb, $ext];
        }

        $bin = file_get_contents($tmp);
        if ($bin === false) {
            return null;
        }
        $src = @imagecreatefromstring($bin);
        if (!$src) {
            return null;
        }
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w < 1 || $h < 1) {
            imagedestroy($src);
            return null;
        }

        $preferWebp = !empty(config('image_prefer_webp', true)) && function_exists('imagewebp');
        $ext = $preferWebp ? 'webp' : 'jpg';

        $fullImg = self::resizeCanvas($src, $w, $h, self::maxEdge());
        $thumbImg = self::resizeCanvas($src, $w, $h, self::thumbEdge());
        imagedestroy($src);

        $full = sys_get_temp_dir() . '/ap_full_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $thumb = sys_get_temp_dir() . '/ap_th_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $okFull = self::saveImage($fullImg, $full, $ext);
        $okThumb = self::saveImage($thumbImg, $thumb, $ext);
        imagedestroy($fullImg);
        imagedestroy($thumbImg);
        if (!$okFull || !$okThumb) {
            @unlink($full);
            @unlink($thumb);
            return null;
        }
        return [$full, $thumb, $ext];
    }

    private static function resizeCanvas($src, int $w, int $h, int $maxEdge)
    {
        $scale = min(1.0, $maxEdge / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $nw, $nh, $transparent);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        return $dst;
    }

    private static function saveImage($img, string $path, string $ext): bool
    {
        if ($ext === 'webp') {
            return imagewebp($img, $path, self::jpegQuality());
        }
        return imagejpeg($img, $path, self::jpegQuality());
    }
}
