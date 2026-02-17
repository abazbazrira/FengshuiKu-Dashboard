<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $guard  = 'web';
        $prefix = 'admin.';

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

        $super = Role::findOrCreate('Super Admin', $guard);
        $admin = Role::findOrCreate('Admin', $guard);
        $staff = Role::findOrCreate('Staff', $guard);

        // $adminPerms = Permission::query()
        //     ->where('guard_name', $guard)
        //     ->where('name', 'like', $prefix . '%')
        //     ->where('name', 'not like', 'admin.permissions.%')
        //     ->get();

        // $admin->syncPermissions($adminPerms);
        $modules = config('rbac.modules', []);
        $presets = config('rbac.role_presets', []);
        $prefix  = config('rbac.route_prefix', 'admin.');
        $guard   = 'web';

        // roles
        $super = Role::findOrCreate('Super Admin', $guard);

        // apply presets
        foreach ($presets as $roleName => $moduleLevels) {
            $role = Role::findOrCreate($roleName, $guard);

            $permIds = [];

            foreach ($moduleLevels as $module => $level) {
                if ($level === 'all') {
                    $permIds = array_merge(
                        $permIds,
                        Permission::query()
                            ->where('guard_name', $guard)
                            ->where('name', 'like', "{$prefix}{$module}.%")
                            ->pluck('id')->all()
                    );
                }

                if ($level === 'read') {
                    // minimal read = index saja
                    $indexName = "{$prefix}{$module}.index";
                    $perm = Permission::query()->where('guard_name', $guard)->where('name', $indexName)->first();
                    if ($perm) $permIds[] = $perm->id;

                    // dashboard read = admin.dashboard (khusus module dashboard)
                    if ($module === 'dashboard') {
                        $dash = Permission::query()->where('guard_name', $guard)->where('name', "{$prefix}dashboard")->first();
                        if ($dash) $permIds[] = $dash->id;
                    }
                }
            }

            $role->syncPermissions(array_values(array_unique($permIds)));
        }

        $staff->syncPermissions(
            Permission::query()
                ->whereIn('name', [
                    'admin.dashboard',
                    'admin.users.index',
                    'admin.roles.index',
                ])
                ->get()
        );

        $email = env('SUPER_ADMIN_EMAIL');

        $user = null;
        if ($email) {
            $user = User::query()->where('email', $email)->first();
        }
        $user ??= User::query()->orderBy('id')->first();

        if ($user) {
            $user->assignRole($super);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
