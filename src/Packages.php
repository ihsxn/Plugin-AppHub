<?php

namespace Custom\ManajemenAplikasi;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use ZipArchive;

final class Packages
{
    public const MAX_BYTES = 120 * 1024 * 1024;

    public static function validZip(string $path, bool $wali = true): bool
    {
        if (!is_file($path) || !is_readable($path) || filesize($path) > self::MAX_BYTES
            || !in_array((new \finfo(FILEINFO_MIME_TYPE))->file($path), ['application/zip', 'application/x-zip-compressed'], true)) {
            return false;
        }
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::RDONLY | ZipArchive::CHECKCONS) !== true) {
            return false;
        }

        $exe = false;
        $seen = [];
        $budget = 512 * 1024 * 1024;
        try {
            if ($zip->numFiles > 512) {
                return false;
            }
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $name = $stat['name'] ?? '';
                $key = strtolower($name);
                if (!$stat || ($stat['encryption_method'] ?? -1) !== ZipArchive::EM_NONE
                    || !preg_match('#\A[a-zA-Z0-9][a-zA-Z0-9._ /()-]*\z#', $name)
                    || preg_match('#[. ](?:/|$)|//|(?:^|/)(?:con|prn|aux|nul|com[1-9]|lpt[1-9]) *(?:[./]|$)#', $key) || isset($seen[$key])
                    || !$zip->getExternalAttributesIndex($i, $os, $attr)
                    || ($os === ZipArchive::OPSYS_UNIX && (($attr >> 16) & 0170000) === 0120000)) {
                    return false;
                }
                $seen[$key] = true;
                if (str_ends_with($name, '/') && $stat['size'] === 0) {
                    continue;
                }
                $program = $wali ? $name === 'Isi Wali Kelas.exe' : !str_contains($name, '/') && str_ends_with($key, '.exe');
                if ($stat['size'] > $budget || ($program ? $exe : !str_ends_with($key, '.txt'))) {
                    return false;
                }
                $stream = $zip->getStreamIndex($i);
                if (!$stream) {
                    return false;
                }
                try {
                    $crc = hash_init('crc32b');
                    // A damaged entry can warn during the read. Reject it by length and CRC below.
                    $read = @hash_update_stream($crc, $stream, $stat['size'] + 1);
                    if ($read !== $stat['size'] || hexdec(hash_final($crc)) !== $stat['crc']) {
                        return false;
                    }
                    $budget -= $read;
                    if ($program) {
                        if (!self::windowsProgram($zip->getFromIndex($i, 65536), $read)) {
                            return false;
                        }
                        $exe = true;
                    }
                } finally {
                    fclose($stream);
                }
            }
            return $exe;
        } finally {
            $zip->close();
        }
    }

    private static function directory(): string
    {
        $root = storage_path('app/manajemen-aplikasi');
        if (!is_dir($root) && !@mkdir($root, 0700, true) && !is_dir($root)) {
            throw new RuntimeException('Penyimpanan privat tidak tersedia.');
        }
        $dir = realpath($root);
        $storage = realpath(storage_path());
        $public = realpath(public_path());
        if (!$dir || !$storage || !$public || $dir !== $storage.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'manajemen-aplikasi'
            || str_starts_with($dir.DIRECTORY_SEPARATOR, $public.DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('Lokasi penyimpanan privat tidak sesuai.');
        }
        return $dir;
    }

    private static function windowsProgram(string $header, int $size): bool
    {
        if (strlen($header) < 64 || !str_starts_with($header, 'MZ')) {
            return false;
        }
        $offset = unpack('V', $header, 60)[1];
        if ($offset < 64 || $offset + 26 > strlen($header) || substr($header, $offset, 4) !== "PE\0\0") {
            return false;
        }
        // NSIS can use a 32-bit launcher for a 64-bit application.
        $pe = unpack('vmachine/vsections/x12/voptional/vflags/vmagic', $header, $offset + 4);
        return (($pe['machine'] === 0x14c && $pe['magic'] === 0x10b && $pe['optional'] >= 96)
                || ($pe['machine'] === 0x8664 && $pe['magic'] === 0x20b && $pe['optional'] >= 112))
            && ($pe['flags'] & 0x2002) === 0x0002
            && $pe['sections'] >= 1 && $pe['sections'] <= 96
            && $offset + 24 + $pe['optional'] + 40 * $pe['sections'] <= $size;
    }

    public static function validateFormat(string $path, object $app): void
    {
        if ($app->method === 'electron') {
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
            if (filesize($path) > self::MAX_BYTES
                || !in_array($mime, ['application/vnd.microsoft.portable-executable', 'application/x-dosexec', 'application/x-msdownload'], true)
                || !self::windowsProgram(file_get_contents($path, false, null, 0, 65536), filesize($path))) {
                throw ValidationException::withMessages(['package' => 'Gunakan installer Windows yang utuh.']);
            }
        } elseif (!self::validZip($path, $app->slug === 'isi-wali-kelas')) {
            throw ValidationException::withMessages(['package' => 'Periksa isi ZIP. Gunakan satu EXE Windows di tingkat teratas dan berkas teks tanpa sandi.']);
        }
    }

    public static function save(UploadedFile $file, object $app, string $version): array
    {
        $installer = $app->method === 'electron';
        $ext = $installer ? 'exe' : 'zip';
        if (!$file->isValid() || strtolower($file->getClientOriginalExtension()) !== $ext) {
            throw ValidationException::withMessages(['package' => 'Pilih berkas .'.$ext.' yang utuh.']);
        }
        if ($installer && !str_ends_with(strtolower($file->getClientOriginalName()), '-'.$version.'.exe')) {
            throw ValidationException::withMessages(['package' => 'Gunakan installer Windows dengan nama berakhiran -'.$version.'.exe.']);
        }
        self::validateFormat($file->getPathname(), $app);
        $directory = self::directory();
        $key = bin2hex(random_bytes(24)).'.'.$ext;
        $size = $file->getSize();
        $free = function_exists('disk_free_space') ? @disk_free_space($directory) : false;
        if ($free !== false && $free < $size) {
            throw ValidationException::withMessages(['package' => 'Ruang penyimpanan tidak cukup untuk menyimpan berkas.']);
        }
        $saved = $directory.DIRECTORY_SEPARATOR.$key;
        try {
            $file->move($directory, $key);
            $sha512 = $installer ? base64_encode(hash_file('sha512', $saved, true)) : null;
            if (!chmod($saved, 0600) || filesize($saved) !== $size || !($hash = hash_file('sha256', $saved))) {
                throw new RuntimeException('Gagal menyimpan berkas.');
            }
        } catch (\Throwable $error) {
            if (!is_link($saved) && is_file($saved) && realpath($saved) === $saved && !@unlink($saved)) {
                report(new RuntimeException('Gagal membersihkan unggahan yang belum tersimpan.'));
            }
            throw $error;
        }
        return ['storage_key' => $key, 'sha256' => $hash, 'size_bytes' => $size, 'sha512' => $sha512];
    }

    private static function path(string $key): ?string
    {
        if (!preg_match('/\A[a-f0-9]{48}\.(?:zip|exe)\z/', $key)) {
            return null;
        }
        $file = self::directory().DIRECTORY_SEPARATOR.$key;
        return !is_link($file) && is_file($file) && realpath($file) === $file && is_readable($file) ? $file : null;
    }

    public static function available(object $release, bool $force = false): ?string
    {
        try {
            $file = self::path($release->storage_key);
            if (!$file) {
                return null;
            }
            clearstatcache(true, $file);
            $stat = stat($file);
            $installer = str_ends_with($file, '.exe');
            if (!$stat || $stat['size'] !== (int) $release->size_bytes || $installer !== ($release->sha512 !== null)) {
                return null;
            }

            // Reuse successful checks only for stable files. PHP stat timestamps have second precision.
            $cacheable = !$force && PHP_OS_FAMILY === 'Linux' && max($stat['mtime'], $stat['ctime']) < time();
            if ($cacheable) {
                $key = 'ma.integrity.'.hash('sha256', implode('|', [$file, $stat['dev'], $stat['ino'],
                    $stat['size'], $stat['mtime'], $stat['ctime'], $release->sha256, $release->sha512]));
                if (Cache::get($key) === true) {
                    return $file;
                }
            }
            if (hash_file('sha256', $file) !== $release->sha256
                || ($installer && base64_encode(hash_file('sha512', $file, true)) !== $release->sha512)) {
                return null;
            }
            if ($cacheable) {
                Cache::put($key, true, 300);
            }
            return $file;
        } catch (RuntimeException | \ErrorException $error) {
            report($error);
            return null;
        }
    }

    public static function discard(array $package): void
    {
        $key = $package['storage_key'];
        $file = self::path($key);
        if ($file && !DB::table('ma_releases')->where('storage_key', $key)->exists()
            && hash_file('sha256', $file) === $package['sha256']) {
            unlink($file);
        }
    }
}
