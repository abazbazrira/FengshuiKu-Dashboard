<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.users.index')->only('index');
        $this->middleware('permission:admin.users.create')->only(['create']);
        $this->middleware('permission:admin.users.store')->only(['store']);
        $this->middleware('permission:admin.users.edit')->only(['edit']);
        $this->middleware('permission:admin.users.update')->only(['update']);
        $this->middleware('permission:admin.users.destroy')->only(['destroy']);
    }

    public function index()
    {
        $users = User::query()
            ->with('roles')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::query()->orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $user = new User();
        $user->name        = $data['name'];
        $user->email       = $data['email'];
        $user->avatar_url  = $data['avatar_url'] ?? null;
        $user->theme       = $data['theme'] ?? 'default';
        $user->theme_color = $data['theme_color'] ?? null;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        } else {
            $user->password = null;
        }

        $user->save();

        $user->syncRoles($data['roles'] ?? []);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dibuat.');
    }

    public function edit(User $user)
    {
        $user->load('roles');
        $roles = Role::query()->orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        $user->name        = $data['name'];
        $user->email       = $data['email'];
        $user->avatar_url  = $data['avatar_url'] ?? null;
        $user->theme       = $data['theme'] ?? $user->theme ?? 'default';
        $user->theme_color = $data['theme_color'] ?? null;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        $user->syncRoles($data['roles'] ?? []);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
