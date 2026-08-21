<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::with('role')->latest()->paginate(10),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
        ]);

        Role::create($validated);

        return back()->with('success', 'Role created.');
    }

    public function assignRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role_id' => ['nullable', 'exists:roles,id'],
        ]);

        $user->update($validated);

        return back()->with('success', 'User role updated.');
    }

    public function destroyRole(Role $role)
    {
        User::where('role_id', $role->id)->update(['role_id' => null]);
        $role->delete();

        return back()->with('success', 'Role deleted.');
    }

    public function logs()
    {
        return view('admin.users.logs', [
            'logs' => ActivityLog::with('user')->latest()->paginate(20),
        ]);
    }
}
