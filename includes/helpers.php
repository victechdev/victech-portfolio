<?php
/*
 * SHARED HELPERS
 *
 * 1. BASE path: detected automatically, so you never edit it by hand again.
 *      Localhost (…/victech-portfolio/…)  ->  '/victech-portfolio'
 *      Live site                          ->  ''
 * 2. asset():   adds ?v=<file modified time> so browsers can cache CSS/JS for a year
 *               and still get the new version the moment you change the file.
 * 3. img_tag(): builds a fast <img>. It makes a small WebP copy of the picture the
 *               first time it is needed (saved in assets/images/thumbs/), then reuses it.
 *               You only ever upload ONE full-size image per screenshot.
 */

if (!defined('BASE')) {
    define('BASE', (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/victech-portfolio/') !== false) ? '/victech-portfolio' : '');
}

/**
 * Contact details and addresses that differ between copies of the site.
 * Private values live in includes/settings.php, which is never published.
 */
function setting(string $key): string
{
    static $all = null;
    if ($all === null) {
        $own = __DIR__ . '/settings.php';
        $all = (is_file($own) ? require $own : []) + require __DIR__ . '/settings.example.php';
    }
    return (string) ($all[$key] ?? '');
}

/** Link to a live project demo. */
function demo_url(string $path): string
{
    return (setting('demo_url') !== '' ? setting('demo_url') : BASE) . $path;
}

/** Link to the CV, or '' when the file is not part of this copy. */
function resume_url(): string
{
    return is_file(SITE_ROOT . '/assets/resume.pdf') ? BASE . '/assets/resume.pdf' : '';
}

define('HELPERS_VERSION', 'c-2026-10-28');
define('SITE_ROOT', dirname(__DIR__));
define('IMG_DIR', SITE_ROOT . '/assets/images');
define('THUMB_DIR', IMG_DIR . '/thumbs');

/** URL of a file inside /assets with a version stamp, e.g. asset('css/style.css'). */
function asset(string $path): string
{
    $file = SITE_ROOT . '/assets/' . $path;
    $v    = is_file($file) ? filemtime($file) : 1;
    return BASE . '/assets/' . $path . '?v=' . $v;
}

/**
 * Returns ['url' => ..., 'w' => ..., 'h' => ...] for an image, resized to $width
 * (never enlarged). Falls back to the original file if resizing is not possible.
 * Returns null when the image does not exist.
 */
/** Why the last img_resized() call used the original image (for img-check.php). */
function img_last_error(?string $set = null): string
{
    static $msg = '';
    if ($set !== null) { $msg = $set; }
    return $msg;
}

function img_resized(string $file, int $width): ?array
{
    img_last_error('');
    $file = basename($file);                       // names only, no folders or ../
    $src  = IMG_DIR . '/' . $file;
    if ($file === '' || !is_file($src)) {
        return null;
    }

    $info = @getimagesize($src);
    if (!$info) {
        return null;
    }
    [$sw, $sh, $type] = $info;

    $original = [
        'url' => BASE . '/assets/images/' . rawurlencode($file) . '?v=' . filemtime($src),
        'w'   => $sw,
        'h'   => $sh,
    ];

    if (!function_exists('imagescale') || !function_exists('imagecreatetruecolor')) {
        img_last_error('GD functions missing');
        return $original;                           // GD image library is not enabled on this server
    }
    $width = min($width, $sw);                      // never enlarge
    // WebP when the server supports it, otherwise a compressed JPG (still much smaller)
    $ext   = function_exists('imagewebp') ? 'webp' : 'jpg';

    $name  = pathinfo($file, PATHINFO_FILENAME);
    $thumb = THUMB_DIR . '/' . $name . '-' . $width . '.' . $ext;

    // Rebuild when the small copy is missing, older than the original, not a real image,
    // or not the size we asked for (for example a file placed there by hand).
    $ti0   = is_file($thumb) ? @getimagesize($thumb) : false;
    $stale = !$ti0 || (int) $ti0[0] !== $width || filemtime($thumb) < filemtime($src);

    if ($stale) {
        if (!is_dir(THUMB_DIR) && !@mkdir(THUMB_DIR, 0755, true) && !is_dir(THUMB_DIR)) {
            img_last_error('could not create the thumbs folder');
            return $original;
        }

        switch ($type) {
            case IMAGETYPE_JPEG: $im = @imagecreatefromjpeg($src); break;
            case IMAGETYPE_PNG:  $im = @imagecreatefrompng($src);  break;
            case IMAGETYPE_WEBP: $im = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false; break;
            default:             $im = false;
        }
        if (!$im) {
            img_last_error('could not open the original image in memory');
            return $original;
        }

        $small = @imagescale($im, $width);
        imagedestroy($im);
        if (!$small) {
            img_last_error('imagescale() failed');
            return $original;
        }

        $tmp = $thumb . '.' . getmypid() . '.tmp';        // write then rename: no half-written files
        if ($ext === 'webp') {
            $ok = @imagewebp($small, $tmp, 80);
        } else {
            $ok = @imagejpeg($small, $tmp, 78);
        }
        imagedestroy($small);
        if (!$ok) {
            @unlink($tmp);
            img_last_error('could not save the small image (' . $ext . ')');
            return $original;
        }
        if (is_file($thumb)) {
            @unlink($thumb);                         // some hosts will not rename over an existing file
        }
        if (!@rename($tmp, $thumb)) {
            if (!@copy($tmp, $thumb)) {
                @unlink($tmp);
                img_last_error('could not move the small image into place');
                return $original;
            }
            @unlink($tmp);
        }
    }

    $ti = @getimagesize($thumb);
    if (!$ti) {
        img_last_error('the small image was saved but cannot be read back');
        return $original;
    }
    return [
        'url' => BASE . '/assets/images/thumbs/' . rawurlencode($name . '-' . $width . '.' . $ext) . '?v=' . filemtime($thumb),
        'w'   => $ti[0],
        'h'   => $ti[1],
    ];
}

/**
 * <img> tag with width, height, lazy loading. Returns '' if the image does not exist,
 * so the caller can show a placeholder instead.
 * Options: 'priority' => true for the one important image at the top of a page.
 */
function img_tag(string $file, string $alt, int $width, array $opt = []): string
{
    $img = img_resized($file, $width);
    if (!$img) {
        return '';
    }
    $priority = !empty($opt['priority']);
    return '<img src="' . htmlspecialchars($img['url']) . '"'
        . ' alt="' . htmlspecialchars($alt) . '"'
        . ' width="' . (int) $img['w'] . '" height="' . (int) $img['h'] . '"'
        . ($priority ? ' fetchpriority="high"' : ' loading="lazy"')
        . ' decoding="async">';
}
