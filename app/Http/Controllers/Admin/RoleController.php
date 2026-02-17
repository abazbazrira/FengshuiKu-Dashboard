<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.roles.index')->only('index');
        $this->middleware('permission:admin.roles.create')->only(['create']);
        $this->middleware('permission:admin.roles.store')->only(['store']);
        $this->middleware('permission:admin.roles.edit')->only(['edit']);
        $this->middleware('permission:admin.roles.update')->only(['update']);
        $this->middleware('permission:admin.roles.destroy')->only(['destroy']);
    }

    public function index()
    {
        $roles = Role::query()
            ->withCount('users')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::query()
            ->where('name', 'like', 'admin.%')
            ->orderBy('name')
            ->get();

        $permissionGroups = $permissions->groupBy(function ($p) {
            $parts = explode('.', $p->name);
            return $parts[1] ?? 'other';
        });

        return view('admin.roles.create', compact('permissionGroups'));
    }

    public function store(StoreRoleRequest $request)
    {
        $data = $request->validated();

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil dibuat.');
    }

    public function edit(Role $role)
    {
        $role->load('permissions');

        $permissions = Permission::query()
            ->where('name', 'like', 'admin.%')
            ->orderBy('name')
            ->get();

        $permissionGroups = $permissions->groupBy(function ($p) {
            $parts = explode('.', $p->name);
            return $parts[1] ?? 'other';
        });

        $selectedPermissionIds = $role->permissions->pluck('id')->all();

        return view('admin.roles.edit', compact('role', 'permissionGroups', 'selectedPermissionIds'));
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $data = $request->validated();

        $role->update([
            'name' => $data['name'],
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil diupdate.');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return back()->with('error', 'Role Super Admin tidak boleh dihapus.');
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
