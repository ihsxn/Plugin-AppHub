<?php

namespace Custom\ManajemenAplikasi;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

final class Catalog
{
    public const METHODS = ['zip' => 'Unduhan ZIP', 'json' => 'ZIP dan versi JSON', 'electron' => 'Electron Windows (NSIS)'];

    public static function icon(object $app): ?string
    {
        if ($app->icon) {
            return $app->icon;
        }
        $file = match ($app->slug) {
            'isi-wali-kelas' => 'screenshot.png',
            'pena-markdown' => 'pena.png',
            default => null,
        };
        return $file ? base64_encode(file_get_contents(dirname(__DIR__).'/public/images/'.$file)) : null;
    }

    public static function url(object $app): string
    {
        return url((in_array($app->slug, ['isi-wali-kelas', 'pena-markdown'], true) ? '' : 'aplikasi/').$app->slug);
    }

    public static function downloadUrl(object $app, string $version): string
    {
        return self::url($app).'/'.ReleaseRules::downloadPath($app, $version);
    }

    public static function listing(bool $published = false)
    {
        return DB::table('ma_applications as app')
            ->leftJoin('ma_releases as rel', function ($join) {
                $join->on('rel.id', '=', 'app.active_release_id')->on('rel.application_id', '=', 'app.id')
                    ->whereNotNull('rel.first_published_at');
            })->select('app.*', 'rel.version', 'rel.release_date', 'rel.size_bytes', 'rel.storage_key', 'rel.sha256', 'rel.sha512')
            ->when($published, fn ($query) => $query->whereNotNull('rel.id'))
            ->orderBy('app.name')->orderBy('app.id')->simplePaginate(16);
    }

    public static function application(string $slug, bool $lock = false): object
    {
        $query = DB::table('ma_applications')->where('slug', $slug);
        return ($lock ? $query->lockForUpdate() : $query)->firstOrFail();
    }

    public static function releases(object $app): Builder
    {
        return DB::table('ma_releases')->where('application_id', $app->id);
    }

    public static function active(object $app): ?object
    {
        return $app->active_release_id
            ? self::releases($app)->whereNotNull('first_published_at')->find($app->active_release_id)
            : null;
    }

    public static function revision(object $app, ?object $release): string
    {
        return hash('sha256', json_encode([$app->id, $app->revision, $release], JSON_THROW_ON_ERROR));
    }

    public static function size(object $release): string
    {
        return number_format($release->size_bytes / 1048576, 2, ',', '.').' MiB';
    }

    public static function date(object $release): string
    {
        return \Illuminate\Support\Carbon::parse($release->release_date)->locale('id')->translatedFormat('j F Y');
    }
}
