<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';

        $superRole = Role::findOrCreate('Super Admin', $guard);
        $adminRole = Role::findOrCreate('Admin', $guard);

        $superEmail = env('SEED_SUPER_ADMIN_EMAIL', 'superadmin@local.test');
        $superPass  = env('SEED_SUPER_ADMIN_PASSWORD', 'password123');

        $superUser = User::updateOrCreate(
            ['email' => $superEmail],
            [
                'name'              => env('SEED_SUPER_ADMIN_NAME', 'Super Admin'),
                'password'          => Hash::make($superPass),
                'email_verified_at' => now(),
                // 'avatar_url'        => env('SEED_SUPER_ADMIN_AVATAR', null),
                // 'theme'             => env('SEED_SUPER_ADMIN_THEME', 'default'),
                // 'theme_color'       => env('SEED_SUPER_ADMIN_THEME_COLOR', null),
            ]
        );

        $superUser->syncRoles([$superRole->name]);

        $adminEmail = env('SEED_ADMIN_EMAIL', 'admin@local.test');
        $adminPass  = env('SEED_ADMIN_PASSWORD', 'password123');

        $adminUser = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name'              => env('SEED_ADMIN_NAME', 'Admin'),
                'password'          => Hash::make($adminPass),
                'email_verified_at' => now(),
                // 'avatar_url'        => env('SEED_ADMIN_AVATAR', null),
                // 'theme'             => env('SEED_ADMIN_THEME', 'default'),
                // 'theme_color'       => env('SEED_ADMIN_THEME_COLOR', null),
            ]
        );

        $adminUser->syncRoles([$adminRole->name]);

        $this->command?->info("✅ Super Admin: {$superEmail} / {$superPass}");
        $this->command?->info("✅ Admin      : {$adminEmail} / {$adminPass}");
    }
}
