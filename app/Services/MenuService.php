<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class MenuService
{
    public function getSidebarMenu(?User $user): Collection
    {
        if (! $user) {
            return collect();
        }

        return MenuCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with([
                'menus' => fn ($query) => $query
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with([
                        'children' => fn ($childQuery) => $childQuery
                            ->where('is_active', true)
                            ->orderBy('sort_order'),
                    ]),
            ])
            ->get()
            ->map(function (MenuCategory $category) use ($user) {
                $menus = $category->menus
                    ->map(fn (Menu $menu) => $this->transformMenu($menu, $user))
                    ->filter()
                    ->values();

                if ($menus->isEmpty()) {
                    return null;
                }

                return [
                    'name' => $category->name,
                    'icon' => $category->icon,
                    'menus' => $menus,
                ];
            })
            ->filter()
            ->values();
    }

    protected function transformMenu(Menu $menu, User $user): ?array
    {
        $children = $menu->children
            ->map(fn (Menu $child) => $this->transformMenu($child, $user))
            ->filter()
            ->values();

        $canViewCurrentMenu = $this->canViewMenu($menu, $user);

        if (! $canViewCurrentMenu && $children->isEmpty()) {
            return null;
        }

        if ($menu->route_name && ! Route::has($menu->route_name) && $children->isEmpty()) {
            return null;
        }

        return [
            'title' => $menu->title,
            'icon' => $menu->icon,
            'route_name' => $menu->route_name,
            'children' => $children,
        ];
    }

    protected function canViewMenu(Menu $menu, User $user): bool
    {
        if (! $menu->is_active) {
            return false;
        }

        if (blank($menu->permission_name)) {
            return true;
        }

        return $user->can($menu->permission_name);
    }
}
