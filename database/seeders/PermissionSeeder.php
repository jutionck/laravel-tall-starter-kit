<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    private const PERMISSIONS = [
        'operator.dashboard.view',
        'operator.accounts.manage',
        'operator.user-roles.manage',
        'operator.announcements.manage',
        'operator.roles.manage',
        'operator.permissions.manage',
        'operator.menus.manage',
    ];

    private const ROLE_PERMISSION_MAP = [
        'operator' => [
            'operator.dashboard.view',
            'operator.accounts.manage',
            'operator.user-roles.manage',
            'operator.announcements.manage',
            'operator.roles.manage',
            'operator.permissions.manage',
            'operator.menus.manage',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::ROLE_PERMISSION_MAP as $roleName => $permissionNames) {
            $role = Role::query()
                ->where('name', $roleName)
                ->where('guard_name', 'web')
                ->first();

            if (! $role) {
                continue;
            }

            $role->syncPermissions($permissionNames);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
