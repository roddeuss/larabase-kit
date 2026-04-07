<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::query()->firstOrCreate([
            'name' => config('larabasekit.super_admin_role'),
            'guard_name' => 'web',
        ]);

        $superAdminRole->syncPermissions(Permission::query()->pluck('name')->all());

        $adminConfig = config('larabasekit.default_admin');

        $admin = User::query()->firstOrCreate(
            ['email' => $adminConfig['email']],
            [
                'name' => $adminConfig['name'],
                'password' => Hash::make($adminConfig['password']),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $admin->syncRoles([$superAdminRole]);
    }
}
