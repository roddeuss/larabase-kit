<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class RoleService
{
    public function paginateForIndex(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        return Role::query()
            ->withCount('users')
            ->with('permissions')
            ->when($search, function ($query, $search) {
                $query->whereRaw('LOWER(name) LIKE ?', ['%'.strtolower($search).'%']);
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getGroupedPermissions(): Collection
    {
        return Permission::query()
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission) => explode('.', $permission->name)[0]);
    }

    public function create(array $data, User $actor): Role
    {
        return DB::transaction(function () use ($data, $actor): Role {
            $role = Role::query()->create([
                'name' => $data['name'],
                'guard_name' => 'web',
            ]);

            $permissions = $data['permissions'] ?? [];
            $role->syncPermissions($permissions);

            app(ActivityLogService::class)->log(
                'created',
                "Role dibuat: {$role->name}",
                [
                    'module' => 'roles',
                    'role' => $role->name,
                    'permissions' => $permissions,
                ],
                $role,
                $actor
            );

            if ($permissions !== []) {
                app(ActivityLogService::class)->log(
                    'permission-sync',
                    "Permission role disinkronkan: {$role->name}",
                    [
                        'module' => 'roles',
                        'role' => $role->name,
                        'permissions' => $permissions,
                    ],
                    $role,
                    $actor
                );
            }

            return $role;
        });
    }

    public function update(Role $role, array $data, User $actor): Role
    {
        return DB::transaction(function () use ($role, $data, $actor): Role {
            $role->update([
                'name' => $data['name'],
            ]);

            $permissions = $data['permissions'] ?? [];
            $role->syncPermissions($permissions);

            app(ActivityLogService::class)->log(
                'updated',
                "Role diperbarui: {$role->name}",
                [
                    'module' => 'roles',
                    'role' => $role->name,
                    'permissions' => $permissions,
                ],
                $role,
                $actor
            );

            app(ActivityLogService::class)->log(
                'permission-sync',
                "Permission role disinkronkan: {$role->name}",
                [
                    'module' => 'roles',
                    'role' => $role->name,
                    'permissions' => $permissions,
                ],
                $role,
                $actor
            );

            return $role->load('permissions');
        });
    }

    public function delete(Role $role, User $actor): void
    {
        DB::transaction(function () use ($role, $actor): void {
            $roleName = $role->name;
            $role->delete();

            app(ActivityLogService::class)->log(
                'deleted',
                "Role dihapus: {$roleName}",
                [
                    'module' => 'roles',
                    'role' => $roleName,
                ],
                null,
                $actor
            );
        });
    }
}
