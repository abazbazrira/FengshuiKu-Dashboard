<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePermissionRequest;
use App\Http\Requests\Admin\UpdatePermissionRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.permissions.index')->only('index');
        $this->middleware('permission:admin.permissions.create')->only(['create']);
        $this->middleware('permission:admin.permissions.store')->only(['store']);
        $this->middleware('permission:admin.permissions.edit')->only(['edit']);
        $this->middleware('permission:admin.permissions.update')->only(['update']);
        $this->middleware('permission:admin.permissions.destroy')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $permissions = Permission::query()
            ->when($q !== '', fn($qq) => $qq->where('name', 'ilike', "%{$q}%"))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.permissions.index', compact('permissions', 'q'));
    }

    public function create()
    {
        return view('admin.permissions.create');
    }

    public function store(StorePermissionRequest $request)
    {
        $data = $request->validated();

        Permission::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'Permission berhasil dibuat.');
    }

    public function edit(Permission $permission)
    {
        if (str_starts_with($permission->name, 'admin.')) {
            return redirect()
                ->route('admin.permissions.index')
                ->with('error', 'Permission admin.* sebaiknya dikelola via rbac:generate, bukan edit manual.');
        }

        return view('admin.permissions.edit', compact('permission'));
    }

    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
        if (str_starts_with($permission->name, 'admin.')) {
            return redirect()
                ->route('admin.permissions.index')
                ->with('error', 'Permission admin.* sebaiknya dikelola via rbac:generate.');
        }

        $data = $request->validated();

        $permission->update([
            'name' => $data['name'],
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'Permission berhasil diupdate.');
    }

    public function destroy(Permission $permission)
    {
        if (str_starts_with($permission->name, 'admin.')) {
            return redirect()
                ->route('admin.permissions.index')
                ->with('error', 'Permission admin.* sebaiknya dikelola via rbac:generate, bukan delete manual.');
        }

        $permission->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'Permission berhasil dihapus.');
    }
}
