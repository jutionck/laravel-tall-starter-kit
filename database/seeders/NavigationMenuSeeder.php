<?php

namespace Database\Seeders;

use App\Models\NavigationMenu;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class NavigationMenuSeeder extends Seeder
{
    public function run(): void
    {
        // Setup initial Permissions explicitly
        Permission::firstOrCreate(['name' => 'operator.dashboard.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'operator.accounts.manage', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'operator.user-roles.manage', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'operator.roles.manage', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'operator.permissions.manage', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'operator.menus.manage', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'operator.announcements.manage', 'guard_name' => 'web']);

        // Dashboard
        NavigationMenu::firstOrCreate(['route' => 'operator.dashboard'], [
            'name' => 'Dashboard',
            'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            'order' => 1,
            'permission_name' => 'operator.dashboard.view',
            'is_active' => true,
        ]);

        // Settings
        NavigationMenu::firstOrCreate(['route' => 'operator.settings.index'], [
            'name' => 'Pengaturan Sistem',
            'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16M9 7v10M15 7v10"/></svg>',
            'order' => 2,
            'permission_name' => 'operator.dashboard.view',
            'is_active' => true,
        ]);

        // Audit Logs
        NavigationMenu::firstOrCreate(['route' => 'operator.audit-logs.index'], [
            'name' => 'Audit Log',
            'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            'order' => 3,
            'permission_name' => 'operator.dashboard.view',
            'is_active' => true,
        ]);

        // Administration (Parent)
        $adminMenu = NavigationMenu::firstOrCreate(['name' => 'Administration'], [
            'route' => null,
            'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7"/></svg>',
            'order' => 4,
            'permission_name' => null,
            'is_active' => true,
        ]);

        // Submenus of Administration
        NavigationMenu::firstOrCreate(['route' => 'operator.accounts.index'], [
            'name' => 'Akun Pengguna',
            'parent_id' => $adminMenu->id,
            'order' => 1,
            'permission_name' => 'operator.accounts.manage',
            'is_active' => true,
        ]);

        NavigationMenu::firstOrCreate(['route' => 'operator.user-roles.index'], [
            'name' => 'Role Pengguna',
            'parent_id' => $adminMenu->id,
            'order' => 2,
            'permission_name' => 'operator.user-roles.manage',
            'is_active' => true,
        ]);

        NavigationMenu::firstOrCreate(['route' => 'operator.roles.index'], [
            'name' => 'Manajemen Role',
            'parent_id' => $adminMenu->id,
            'order' => 3,
            'permission_name' => 'operator.roles.manage',
            'is_active' => true,
        ]);

        NavigationMenu::firstOrCreate(['route' => 'operator.permissions.index'], [
            'name' => 'Manajemen Permission',
            'parent_id' => $adminMenu->id,
            'order' => 4,
            'permission_name' => 'operator.permissions.manage',
            'is_active' => true,
        ]);

        NavigationMenu::firstOrCreate(['route' => 'operator.menus.index'], [
            'name' => 'Manajemen Menu Navigator',
            'parent_id' => $adminMenu->id,
            'order' => 5,
            'permission_name' => 'operator.menus.manage',
            'is_active' => true,
        ]);
        
        NavigationMenu::firstOrCreate(['route' => 'operator.announcements.index'], [
            'name' => 'Pengumuman Terkini',
            'parent_id' => $adminMenu->id,
            'order' => 6,
            'permission_name' => 'operator.announcements.manage',
            'is_active' => true,
        ]);
    }
}
