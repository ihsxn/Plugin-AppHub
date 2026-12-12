<?php

namespace Custom\ManajemenAplikasi;

use Botble\PluginManagement\Abstracts\PluginOperationAbstract;

class Plugin extends PluginOperationAbstract
{
    public static function activate(): void
    {
        foreach (['zip', 'mbstring', 'fileinfo'] as $extension) {
            if (!extension_loaded($extension)) {
                throw new \RuntimeException('Aktifkan ekstensi PHP '.$extension.' terlebih dahulu.');
            }
        }
    }

    public static function deactivate(): void
    {
    }

    public static function remove(): void
    {
        // Riwayat rilis dan berkas privat harus bertahan saat plugin dipasang ulang.
    }
}
