<?php
declare(strict_types=1);

require_once __DIR__ . '/ImageService.php';
require_once __DIR__ . '/StorageService.php';
require_once dirname(__DIR__) . '/Db.php';

/**
 * Vehicle photo upload with resize, thumb, photo cap, local/R2 storage.
 */
class MediaService
{
    /**
     * @return array{file_path:string,thumb_path:?string}|null
     */
    public static function uploadVehicleImage(array $file, string $subdir = 'vehicles'): ?array
    {
        $processed = ImageService::processUpload($file);
        if (!$processed) {
            // fallback: store original via StorageService for non-image docs edge case
            return null;
        }
        [$fullLocal, $thumbLocal, $ext] = $processed;
        $stamp = date('YmdHis') . '_' . bin2hex(random_bytes(4));
        $fullName = $stamp . '.' . $ext;
        $thumbName = $stamp . '_thumb.' . $ext;

        $filePath = StorageService::putFile($fullLocal, $subdir, $fullName);
        $thumbPath = StorageService::putFile($thumbLocal, $subdir, $thumbName);
        if (!$filePath) {
            if ($thumbPath) {
                StorageService::delete($thumbPath);
            }
            return null;
        }
        return [
            'file_path' => $filePath,
            'thumb_path' => $thumbPath,
        ];
    }

    public static function canAddPhoto(int $vehicleId): bool
    {
        $count = (int) (Db::fetch(
            'SELECT COUNT(*) c FROM vehicle_images WHERE vehicle_id = ?',
            [$vehicleId]
        )['c'] ?? 0);
        return $count < ImageService::maxPhotosPerVehicle();
    }

    public static function remainingSlots(int $vehicleId): int
    {
        $count = (int) (Db::fetch(
            'SELECT COUNT(*) c FROM vehicle_images WHERE vehicle_id = ?',
            [$vehicleId]
        )['c'] ?? 0);
        return max(0, ImageService::maxPhotosPerVehicle() - $count);
    }

    public static function deleteImageRow(array $img): void
    {
        if (!empty($img['file_path'])) {
            StorageService::delete((string) $img['file_path']);
        }
        if (!empty($img['thumb_path'])) {
            StorageService::delete((string) $img['thumb_path']);
        }
    }

    /** Prefer thumb for cards/lists. */
    public static function listingPath(?string $thumbPath, ?string $filePath): string
    {
        $p = $thumbPath ?: $filePath;
        return $p ? StorageService::url($p) : '';
    }
}
