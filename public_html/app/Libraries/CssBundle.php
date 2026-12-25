<?php

namespace App\Libraries;

/**
 * Joins the site's stylesheets into one minified file, public/assets/css/site.min.css,
 * so a page loads one local stylesheet instead of five (two of them from other servers).
 *
 * The file is rebuilt automatically whenever one of the parts below is newer than it,
 * so you keep editing style.css and premium.css as before.
 *
 * vendor/bootstrap.purged.min.css holds only the Bootstrap 5.3.3 rules this site uses.
 * If you start using a Bootstrap class that isn't there yet, add its rule to premium.css.
 */
class CssBundle
{
    private const PARTS = [
        'vendor/fonts.min.css',
        'vendor/bootstrap.purged.min.css',
        'vendor/icons.min.css',
        'style.css',
        'premium.css',
    ];

    private const TARGET = 'site.min.css';

    /** URL of the bundle with a version number, or null when it can't be built (then use the separate files). */
    public static function url(): ?string
    {
        $dir    = FCPATH . 'assets/css/';
        $target = $dir . self::TARGET;
        $newest = 0;
        foreach (self::PARTS as $part) {
            $time = @filemtime($dir . $part);
            if ($time === false) {
                return null;
            }
            $newest = max($newest, $time);
        }

        $built = @filemtime($target);
        if ($built === false || $built < $newest) {
            if (!self::build($dir, $target)) {
                return null;
            }
            clearstatcache(true, $target);
            $built = @filemtime($target);
        }

        return base_url('assets/css/' . self::TARGET) . '?v=' . $built;
    }

    private static function build(string $dir, string $target): bool
    {
        $css = '';
        foreach (self::PARTS as $part) {
            $text = (string) file_get_contents($dir . $part);
            if (str_starts_with($part, 'vendor/')) {
                $text = str_replace('../../fonts/', '../fonts/', $text);
            } else {
                $text = self::minify($text);
            }
            $css .= $text . "\n";
        }

        $tmp = $target . '.' . getmypid() . '.tmp';
        if (@file_put_contents($tmp, $css) === false) {
            return false;
        }

        return @rename($tmp, $target);
    }

    /** Light minifier: removes comments and extra whitespace. */
    private static function minify(string $css): string
    {
        $css = preg_replace('#/\*.*?\*/#s', '', $css);
        $css = preg_replace('/\s+/', ' ', $css);
        $css = preg_replace('/\s*([{};,>])\s*/', '$1', $css);
        $css = preg_replace('/;}/', '}', $css);

        return trim($css);
    }
}
