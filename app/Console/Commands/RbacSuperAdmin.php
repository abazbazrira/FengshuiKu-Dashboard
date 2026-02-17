<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class RbacSuperAdmin extends Command
{
    protected $signature = 'rbac:super-admin {email} {--guard=web}';
    protected $description = 'Assign role Super Admin ke user.';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $guard = (string) $this->option('guard');

        $user = User::query()->where('email', $email)->first();
        if (! $user) {
            $this->error("User not found: {$email}");
            return self::FAILURE;
        }

        $role = Role::findOrCreate('Super Admin', $guard);
        $user->assignRole($role);

        $this->info("OK: {$email} assigned as Super Admin.");
        return self::SUCCESS;
    }
}
