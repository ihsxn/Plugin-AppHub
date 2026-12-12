<?php

namespace Custom\ManajemenAplikasi\Providers;

use Botble\Base\Facades\DashboardMenu;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Illuminate\Support\ServiceProvider;

class ManajemenAplikasiServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot(): void
    {
        $this->setNamespace('plugins/manajemen-aplikasi')
            ->loadAndPublishConfigurations(['permissions'])
            ->loadMigrations()
            ->loadAndPublishViews()
            ->loadRoutes(['web']);

        DashboardMenu::default()->beforeRetrieving(function (): void {
            DashboardMenu::make()->registerItem([
                'id' => 'cms-plugins-manajemen-aplikasi',
                'priority' => 58,
                'parent_id' => null,
                'name' => 'Manajemen Aplikasi',
                'icon' => 'ti ti-apps',
                'url' => route('ma.apps'),
                'permissions' => ['ma.index'],
            ]);
        });
    }
}
