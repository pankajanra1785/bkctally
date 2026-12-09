<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/helpers.php';

/**
 * Local disk or S3-compatible (Cloudflare R2 / AWS S3) storage.
 * No Composer required — uses Signature V4 for PUT/DELETE.
 */
class StorageService
{
    public static function driver(): string
    {
        $d = strtolower((string) (config('storage_driver', 'local') ?: 'local'));
        return in_array($d, ['local', 's3', 'r2'], true) ? $d : 'local';
    }

    public static function isRemote(): bool
    {
        return self::driver() !== 'local';
    }

    public static function publicBaseUrl(): string
    {
        $cdn = rtrim((string) (config('storage_cdn_url', '') ?: ''), '/');
        if ($cdn !== '') {
            return $cdn;
        }
        if (self::isRemote()) {
            $bucket = (string) config('storage_bucket', '');
            $endpoint = rtrim((string) config('storage_endpoint', ''), '/');
            if ($endpoint && $bucket) {
                return $endpoint . '/' . $bucket;
            }
        }
        return rtrim((string) config('base_url', ''), '/');
    }

    /**
     * Store a local file under key "uploads/{subdir}/{name}".
     * Returns relative path (uploads/...) or full CDN URL path stored in DB.
     */
    public static function putFile(string $localPath, string $subdir, string $filename): ?string
    {
        $subdir = trim(str_replace('..', '', $subdir), '/');
        $key = 'uploads/' . $subdir . '/' . $filename;
        if (!is_file($localPath)) {
            return null;
        }

        if (!self::isRemote()) {
            $dir = base_path('uploads/' . $subdir);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $dest = $dir . '/' . $filename;
            if (!@rename($localPath, $dest) && !@copy($localPath, $dest)) {
                return null;
            }
            @unlink($localPath);
            return $key;
        }

        $body = file_get_contents($localPath);
        if ($body === false) {
            return null;
        }
        $mime = self::mimeFor($filename);
        $ok = self::s3Put($key, $body, $mime);
        @unlink($localPath);
        return $ok ? $key : null;
    }

    public static function delete(string $path): void
    {
        $path = ltrim($path, '/');
        if ($path === '') {
            return;
        }
        if (!self::isRemote()) {
            $full = base_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
            return;
        }
        self::s3Delete($path);
    }

    public static function url(string $path): string
    {
        if ($path === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $base = self::publicBaseUrl();
        return $base . '/' . ltrim($path, '/');
    }

    private static function mimeFor(string $filename): string
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return match ($ext) {
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
            default => 'image/jpeg',
        };
    }

    private static function s3Put(string $key, string $body, string $contentType): bool
    {
        $bucket = (string) config('storage_bucket', '');
        $access = (string) config('storage_access_key', '');
        $secret = (string) config('storage_secret_key', '');
        $region = (string) (config('storage_region', 'auto') ?: 'auto');
        $endpoint = rtrim((string) config('storage_endpoint', ''), '/');
        if ($bucket === '' || $access === '' || $secret === '' || $endpoint === '') {
            return false;
        }

        $host = parse_url($endpoint, PHP_URL_HOST) ?: '';
        $uri = '/' . $bucket . '/' . implode('/', array_map('rawurlencode', explode('/', $key)));

        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        $payloadHash = hash('sha256', $body);
        $canonicalHeaders = "content-type:{$contentType}\nhost:{$host}\nx-amz-content-sha256:{$payloadHash}\nx-amz-date:{$amzDate}\n";
        $signedHeaders = 'content-type;host;x-amz-content-sha256;x-amz-date';
        $canonicalRequest = "PUT\n{$uri}\n\n{$canonicalHeaders}\n{$signedHeaders}\n{$payloadHash}";
        $algorithm = 'AWS4-HMAC-SHA256';
        $credentialScope = "{$dateStamp}/{$region}/s3/aws4_request";
        $stringToSign = "{$algorithm}\n{$amzDate}\n{$credentialScope}\n" . hash('sha256', $canonicalRequest);
        $signingKey = self::signingKey($secret, $dateStamp, $region, 's3');
        $signature = hash_hmac('sha256', $stringToSign, $signingKey);
        $authorization = "{$algorithm} Credential={$access}/{$credentialScope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

        $url = $endpoint . $uri;
        $headers = [
            'Content-Type: ' . $contentType,
            'Host: ' . $host,
            'X-Amz-Content-Sha256: ' . $payloadHash,
            'X-Amz-Date: ' . $amzDate,
            'Authorization: ' . $authorization,
            'Content-Length: ' . strlen($body),
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
        ]);
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $code >= 200 && $code < 300;
    }

    private static function s3Delete(string $key): void
    {
        $bucket = (string) config('storage_bucket', '');
        $access = (string) config('storage_access_key', '');
        $secret = (string) config('storage_secret_key', '');
        $region = (string) (config('storage_region', 'auto') ?: 'auto');
        $endpoint = rtrim((string) config('storage_endpoint', ''), '/');
        if ($bucket === '' || $access === '' || $secret === '' || $endpoint === '') {
            return;
        }
        $host = parse_url($endpoint, PHP_URL_HOST) ?: '';
        $uri = '/' . $bucket . '/' . implode('/', array_map('rawurlencode', explode('/', $key)));
        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        $payloadHash = hash('sha256', '');
        $canonicalHeaders = "host:{$host}\nx-amz-content-sha256:{$payloadHash}\nx-amz-date:{$amzDate}\n";
        $signedHeaders = 'host;x-amz-content-sha256;x-amz-date';
        $canonicalRequest = "DELETE\n{$uri}\n\n{$canonicalHeaders}\n{$signedHeaders}\n{$payloadHash}";
        $algorithm = 'AWS4-HMAC-SHA256';
        $credentialScope = "{$dateStamp}/{$region}/s3/aws4_request";
        $stringToSign = "{$algorithm}\n{$amzDate}\n{$credentialScope}\n" . hash('sha256', $canonicalRequest);
        $signingKey = self::signingKey($secret, $dateStamp, $region, 's3');
        $signature = hash_hmac('sha256', $stringToSign, $signingKey);
        $authorization = "{$algorithm} Credential={$access}/{$credentialScope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

        $ch = curl_init($endpoint . $uri);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'DELETE',
            CURLOPT_HTTPHEADER => [
                'Host: ' . $host,
                'X-Amz-Content-Sha256: ' . $payloadHash,
                'X-Amz-Date: ' . $amzDate,
                'Authorization: ' . $authorization,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
        ]);
        curl_exec($ch);
        curl_close($ch);
    }

    private static function signingKey(string $secret, string $date, string $region, string $service): string
    {
        $kDate = hash_hmac('sha256', $date, 'AWS4' . $secret, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', $service, $kRegion, true);
        return hash_hmac('sha256', 'aws4_request', $kService, true);
    }
}
