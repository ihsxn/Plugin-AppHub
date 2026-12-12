<?php

namespace Custom\ManajemenAplikasi\Http;

use Custom\ManajemenAplikasi\Catalog;
use Custom\ManajemenAplikasi\Packages;
use Custom\ManajemenAplikasi\ReleaseRules;

final class PublicController
{
    private const HEADERS = [
        'Cache-Control' => 'private, no-store, max-age=0',
        'X-Content-Type-Options' => 'nosniff',
        'Content-Security-Policy' => "default-src 'none'; img-src data:; style-src 'unsafe-inline'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'",
        'X-Frame-Options' => 'DENY',
        'Referrer-Policy' => 'no-referrer',
        'X-Robots-Tag' => 'noarchive',
    ];

    public function page(string $slug)
    {
        $application = Catalog::application($slug);
        $release = Catalog::active($application);
        if (!$release) {
            return response('Aplikasi tidak tersedia.', 404, self::HEADERS);
        }
        $offline = !Packages::available($release);
        return response()->view('plugins/manajemen-aplikasi::public', compact('application', 'release', 'offline'),
            $offline ? 503 : 200, self::HEADERS);
    }

    public function version(string $slug)
    {
        $application = Catalog::application($slug);
        $release = Catalog::active($application);
        abort_unless($application->method === 'json', 404);
        if (!$release || !Packages::available($release)) {
            return response()->json(['error' => 'Rilis tidak tersedia.'], $application->active_release_id ? 503 : 404, self::HEADERS);
        }
        return response()->json(['versi' => $release->version, 'catatan' => $release->notes],
            200, self::HEADERS, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function catalog()
    {
        $apps = Catalog::listing(true);
        return response()->view('plugins/manajemen-aplikasi::catalog', compact('apps'), 200, self::HEADERS);
    }

    public function feed(string $slug)
    {
        $app = Catalog::application($slug);
        abort_unless($app->method === 'electron', 404);
        $release = Catalog::active($app);
        if (!$release || !$release->sha512 || !Packages::available($release)) {
            return response('Rilis tidak tersedia.', $app->active_release_id ? 503 : 404, self::HEADERS);
        }

        $path = ReleaseRules::downloadPath($app, $release->version);
        // JSON is a YAML subset. Keep release notes strictly data, never YAML directives.
        $manifest = [
            'version' => $release->version, 'releaseNotes' => $release->notes,
            'releaseDate' => $release->release_date.'T00:00:00+07:00',
            'files' => [['url' => $path, 'sha512' => $release->sha512, 'size' => (int) $release->size_bytes]],
            'path' => $path, 'sha512' => $release->sha512,
        ];
        return response(json_encode($manifest, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            200, ['Content-Type' => 'application/yaml; charset=utf-8'] + self::HEADERS);
    }

    public function download(string $slug, string $version, ?string $filename = null)
    {
        $app = Catalog::application($slug);
        $release = ReleaseRules::validVersion($version)
            ? Catalog::releases($app)->where('version', $version)->whereNotNull('first_published_at')->first()
            : null;
        if (!$release || ($app->method === 'electron' ? $filename !== ReleaseRules::filename($app, $version) : $filename !== null)) {
            return response('Rilis tidak tersedia.', 404, self::HEADERS);
        }
        if ((int) $release->id !== (int) $app->active_release_id) {
            return response('<a href="'.e(Catalog::url($app)).'">Versi ini sudah diarsipkan. Buka halaman unduhan.</a>', 410, self::HEADERS);
        }
        $file = Packages::available($release, true);
        if (!$file) {
            return response('Unduhan sementara tidak tersedia.', 503, self::HEADERS);
        }

        return response()->download($file, ReleaseRules::filename($app, $version), [
            'Content-Type' => $app->method === 'electron' ? 'application/octet-stream' : 'application/zip',
        ] + self::HEADERS)->setPrivate();
    }
}
