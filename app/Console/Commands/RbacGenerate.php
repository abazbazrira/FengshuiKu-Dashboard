<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RbacGenerate extends Command
{
    protected $signature = 'rbac:generate
        {--prefix=admin. : Generate permission untuk route name dengan prefix ini}
        {--guard=web : Guard name}
        {--purge : Hapus permission lama yang tidak ada di route list}';

    protected $description = 'Generate permissions dari route names (Shield-like).';

    public function handle(): int
    {
        $prefix = (string) $this->option('prefix');
        $guard  = (string) $this->option('guard');

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $routeNames = collect(Route::getRoutes())
            ->map(fn($r) => $r->getName())
            ->filter()
            ->filter(fn($name) => str_starts_with($name, $prefix))
            ->unique()
            ->values();

        foreach ($routeNames as $name) {
            Permission::findOrCreate($name, $guard);
        }

        if ($this->option('purge')) {
            Permission::query()
                ->where('guard_name', $guard)
                ->where('name', 'like', $prefix . '%')
                ->whereNotIn('name', $routeNames->all())
                ->delete();
        }

        $this->info("OK: synced {$routeNames->count()} permissions (prefix={$prefix}).");
        return self::SUCCESS;
    }
}
