<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Models\Activity;

class DashboardService
{
    public function getSummary(): array
    {
        return [
            'total_users' => User::count(),
            'total_roles' => Role::count(),
            'total_menu_categories' => MenuCategory::count(),
            'total_menus' => Menu::count(),
        ];
    }

    public function getRecentAuditLogs(int $limit = 8): Collection
    {
        return Activity::query()
            ->with('causer')
            ->latest()
            ->limit($limit)
            ->get();
    }
}
