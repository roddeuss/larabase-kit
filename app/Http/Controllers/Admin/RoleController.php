<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {
        $this->authorizeResource(Role::class, 'role');
    }

    public function index(Request $request): View
    {
        return view('pages.admin.roles.index', [
            'pageTitle' => 'Role Management',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Roles'],
            ],
            'roles' => $this->roleService->paginateForIndex($request->string('search')->toString()),
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.roles.create', [
            'pageTitle' => 'Create Role',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Roles', 'url' => route('admin.roles.index')],
                ['label' => 'Create'],
            ],
            'role' => new Role(),
            'groupedPermissions' => $this->roleService->getGroupedPermissions(),
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $role = $this->roleService->create($request->validated(), $request->user());

        return redirect()
            ->route('admin.roles.edit', $role)
            ->with('flash.type', 'success')
            ->with('flash.message', 'Role berhasil dibuat.');
    }

    public function edit(Role $role): View
    {
        return view('pages.admin.roles.edit', [
            'pageTitle' => 'Edit Role',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Roles', 'url' => route('admin.roles.index')],
                ['label' => $role->name],
            ],
            'role' => $role->load('permissions'),
            'groupedPermissions' => $this->roleService->getGroupedPermissions(),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->update($role, $request->validated(), $request->user());

        return redirect()
            ->route('admin.roles.edit', $role)
            ->with('flash.type', 'success')
            ->with('flash.message', 'Role berhasil diperbarui.');
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        $this->authorize('delete', $role);

        $this->roleService->delete($role, $request->user());

        return redirect()
            ->route('admin.roles.index')
            ->with('flash.type', 'success')
            ->with('flash.message', 'Role berhasil dihapus.');
    }
}
