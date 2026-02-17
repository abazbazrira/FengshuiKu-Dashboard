<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AdminMenuServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->booted(function () {
            $modules = config('rbac.modules', []);
            $groups = config('rbac.menu_groups', []);
            if (empty($modules)) return;

            // Group modules by their group key
            $grouped = [];
            $ungrouped = [];

            foreach ($modules as $key => $m) {
                $route = $m['index_route'] ?? null;
                if (! $route) continue;

                $menuItem = [
                    'text'  => $m['label'] ?? ucfirst($key),
                    'route' => $route,
                    'icon'  => $m['icon'] ?? 'far fa-circle',
                    'can'   => $route,
                ];

                $groupKey = $m['group'] ?? null;
                if ($groupKey && isset($groups[$groupKey])) {
                    $grouped[$groupKey][] = $menuItem;
                } else {
                    $ungrouped[] = $menuItem;
                }
            }

            // Build the menu with grouped submenus
            $menu = [];

            // Add grouped items as expandable submenus
            foreach ($groups as $groupKey => $groupConfig) {
                if (empty($grouped[$groupKey])) continue;

                if (isset($groupConfig['header'])) {
                    $menu[] = ['header' => $groupConfig['header']];
                }

                if (!empty($groupConfig['flat'])) {
                    foreach ($grouped[$groupKey] as $item) {
                        $menu[] = $item;
                    }
                } else {
                    $menu[] = [
                        'text'    => $groupConfig['label'] ?? ucfirst($groupKey),
                        'icon'    => $groupConfig['icon'] ?? 'fas fa-folder',
                        'submenu' => $grouped[$groupKey],
                    ];
                }
            }

            // Add any ungrouped items at the end
            foreach ($ungrouped as $item) {
                $menu[] = $item;
            }

            config()->set('adminlte.menu', array_merge(config('adminlte.menu', []), $menu));
        });
    }
}

