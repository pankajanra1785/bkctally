<?php
/**
 * Sample config — created automatically by install.php
 * Do not commit real credentials.
 */
return [
    'db_host' => '127.0.0.1',
    'db_port' => '3306',
    'db_name' => 'auctionportal',
    'db_user' => 'root',
    'db_pass' => 'root',
    'base_url' => 'http://localhost:8888/gaadi2',
    'timezone' => 'Asia/Kolkata',
    'site_name' => 'Gaadi Experts',

    // Images (Phase 1 policy)
    'image_max_edge' => 1280,
    'image_thumb_edge' => 480,
    'image_jpeg_quality' => 82,
    'image_prefer_webp' => true,
    'image_max_upload_bytes' => 8388608, // 8 MB
    'max_photos_per_vehicle' => 30,

    // Storage: local | r2 | s3  (Phase 2 — move photos off the VPS)
    'storage_driver' => 'local',
    'storage_bucket' => '',
    'storage_access_key' => '',
    'storage_secret_key' => '',
    'storage_region' => 'auto',
    // R2 example: https://<ACCOUNT_ID>.r2.cloudflarestorage.com
    'storage_endpoint' => '',
    // Public CDN URL for images (R2 custom domain or Cloudflare), e.g. https://img.example.com
    'storage_cdn_url' => '',
];
