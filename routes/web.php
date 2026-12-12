<?php

use Botble\Base\Facades\AdminHelper;
use Custom\ManajemenAplikasi\Http\AdminController;
use Custom\ManajemenAplikasi\Http\PublicController;
use Illuminate\Support\Facades\Route;

AdminHelper::registerRoutes(function (): void {
    Route::prefix('manajemen-aplikasi')->group(function (): void {
        foreach ([
            ['GET', '/', 'apps', 'index'],
            ['GET', 'new', 'newApp', 'manage'],
            ['POST', 'new', 'addApp', 'manage'],
            ['GET', '{slug}', 'index', 'index'],
            ['GET', '{slug}/info', 'info', 'info'],
            ['POST', '{slug}/info', 'updateInfo', 'info'],
            ['GET', '{slug}/create', 'create', 'draft'],
            ['POST', '{slug}/drafts', 'store', 'draft'],
            ['GET', '{slug}/{id}/edit', 'edit', 'draft'],
            ['POST', '{slug}/{id}/draft', 'update', 'draft'],
            ['GET', '{slug}/{id}', 'review', 'index'],
            ['POST', '{slug}/{id}/publish', 'publish', 'publish'],
        ] as [$method, $path, $action, $permission]) {
            Route::match([$method], $path, [
                'uses' => '\\'.AdminController::class.'@'.$action,
                'as' => 'ma.'.$action,
                'permission' => 'ma.'.$permission,
            ])->where(['id' => '[1-9][0-9]{0,17}', 'slug' => '[a-z0-9-]{1,60}']);
        }
    });
});


Route::get('aplikasi', [PublicController::class, 'catalog'])->name('public.ma.catalog');

foreach (['{slug}' => 'builtin', 'aplikasi/{slug}' => 'custom'] as $path => $group) {
    Route::prefix($path)->name('public.ma.'.$group.'.')
        ->where(['slug' => $group === 'builtin' ? 'isi-wali-kelas|pena-markdown' : '(?!isi-wali-kelas(?:/|$)|pena-markdown(?:/|$))[a-z0-9-]{1,60}'])
        ->group(function (): void {
            Route::get('/', [PublicController::class, 'page'])->name('page');
            Route::get('versi.json', [PublicController::class, 'version'])->name('version');
            Route::get('latest.yml', [PublicController::class, 'feed'])->name('feed');
            Route::get('unduh/{version}/{filename?}', [PublicController::class, 'download'])
                ->where(['version' => '[0-9.]{5,32}', 'filename' => '[A-Za-z0-9.-]{1,110}'])->name('download');
        });
}
