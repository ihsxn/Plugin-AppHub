<?php

namespace Custom\ManajemenAplikasi;

final class ReleaseRules
{
    public static function validVersion(string $version): bool
    {
        $parts = explode('.', $version);
        if (count($parts) !== 3) {
            return false;
        }

        foreach ($parts as $part) {
            if (!preg_match('/\A(?:0|[1-9][0-9]{0,9})\z/', $part) || (int) $part > 2147483647) {
                return false;
            }
        }

        return true;
    }

    public static function units(string $text): int
    {
        // The Windows client checks .NET String.Length, including surrogate pairs.
        return intdiv(strlen(mb_convert_encoding($text, 'UTF-16LE', 'UTF-8')), 2);
    }

    public static function filename(object $app, string $version): string
    {
        $name = str_replace(' ', '-', ucwords(str_replace('-', ' ', $app->slug)));
        return $app->method === 'electron' ? "$name-Setup-$version.exe" : "$name-v$version-win-x64.zip";
    }

    public static function downloadPath(object $app, string $version): string
    {
        return 'unduh/'.$version.($app->method === 'electron' ? '/'.self::filename($app, $version) : '');
    }
}
