<?php
/**
 * Convert near-black logo background to transparency for dark headers.
 */
$src = dirname(__DIR__) . '/assets/img/logo-gaadi-experts.png';
$bak = dirname(__DIR__) . '/assets/img/logo-gaadi-experts-original.png';
$out = dirname(__DIR__) . '/assets/img/logo-gaadi-experts.png';

if (!is_file($bak) && is_file($src)) {
    copy($src, $bak);
}
$im = @imagecreatefrompng(is_file($bak) ? $bak : $src);
if (!$im) {
    fwrite(STDERR, "Could not read PNG\n");
    exit(1);
}

$w = imagesx($im);
$h = imagesy($im);
$dst = imagecreatetruecolor($w, $h);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefilledrectangle($dst, 0, 0, $w, $h, $transparent);
imagealphablending($dst, true);

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgb = imagecolorat($im, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        // Treat near-black as background
        if ($r < 32 && $g < 32 && $b < 32) {
            continue;
        }
        $col = imagecolorallocatealpha($dst, $r, $g, $b, 0);
        imagesetpixel($dst, $x, $y, $col);
    }
}

imagealphablending($dst, false);
imagesavealpha($dst, true);
imagepng($dst, $out, 6);
imagedestroy($im);
imagedestroy($dst);
echo "Transparent logo written ({$w}x{$h})\n";
