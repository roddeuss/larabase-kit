<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $mainCategory = MenuCategory::query()->updateOrCreate(
            ['name' => 'Main'],
            [
                'icon' => 'home',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $accessCategory = MenuCategory::query()->updateOrCreate(
            ['name' => 'Access Control'],
            [
                'icon' => 'shield-check',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $systemCategory = MenuCategory::query()->updateOrCreate(
            ['name' => 'System'],
            [
                'icon' => 'settings',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        Menu::query()->updateOrCreate(
            ['title' => 'Dashboard', 'menu_category_id' => $mainCategory->id],
            [
                'parent_id' => null,
                'route_name' => 'admin.dashboard',
                'icon' => 'home',
                'permission_name' => 'dashboard.view',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Menu::query()->updateOrCreate(
            ['title' => 'Roles', 'menu_category_id' => $accessCategory->id],
            [
                'parent_id' => null,
                'route_name' => 'admin.roles.index',
                'icon' => 'shield-check',
                'permission_name' => 'roles.view',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Menu::query()->updateOrCreate(
            ['title' => 'Users', 'menu_category_id' => $accessCategory->id],
            [
                'parent_id' => null,
                'route_name' => 'admin.users.index',
                'icon' => 'users',
                'permission_name' => 'users.view',
                'sort_order' => 2,
                'is_active' => false,
            ]
        );

        Menu::query()->updateOrCreate(
            ['title' => 'Menu Categories', 'menu_category_id' => $systemCategory->id],
            [
                'parent_id' => null,
                'route_name' => 'admin.menu-categories.index',
                'icon' => 'folder',
                'permission_name' => 'menu-categories.view',
                'sort_order' => 1,
                'is_active' => false,
            ]
        );

        Menu::query()->updateOrCreate(
            ['title' => 'Menus', 'menu_category_id' => $systemCategory->id],
            [
                'parent_id' => null,
                'route_name' => 'admin.menus.index',
                'icon' => 'folder',
                'permission_name' => 'menus.view',
                'sort_order' => 2,
                'is_active' => false,
            ]
        );

        Menu::query()->updateOrCreate(
            ['title' => 'Audit Logs', 'menu_category_id' => $systemCategory->id],
            [
                'parent_id' => null,
                'route_name' => 'admin.audit-logs.index',
                'icon' => 'settings',
                'permission_name' => 'audit-logs.view',
                'sort_order' => 3,
                'is_active' => false,
            ]
        );
    }
}
