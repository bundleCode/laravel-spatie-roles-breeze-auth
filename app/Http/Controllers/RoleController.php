<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
    //Spatie’s PermissionMiddleware
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('view roles'), only: ['index']),
            new Middleware(PermissionMiddleware::using('create roles'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('edit roles'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('delete roles'), only: ['destroy']),
        ];
    }
    //display all roles
    public function index()
    {
        $roles = Role::with('permissions:id,name')->orderBy('created_at', 'ASC')->paginate(10);
        return view('roles.index', ['roles' => $roles]);
    }
    //show role create page
    public function create()
    {
        $permissions = Permission::orderBy('created_at', 'asc')->get();
        return view('roles.create', compact('permissions'));
    }
    //store roles in db
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'          => 'required|string|min:4|max:40|unique:roles,name',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'nullable|string|exists:permissions,name',
        ]);
        $role = Role::create(['name' => $validatedData['name']]);
        // Assign permissions
        // foreach ($validatedData['permissions'] as $permission) {
        //     $role->givePermissionTo($permission);
        // }

        $role->syncPermissions($validatedData['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role created successfully');
    }

    //show role edit page
    public function edit(Role $role)
    {
        $permissions        = Permission::orderBy('created_at', 'asc')->get();
        $roleHasPermissions = $role->permissions()->pluck('name');
        return view('roles.edit', compact('permissions', 'role', 'roleHasPermissions'));
    }

    //update a role with it permissions
    public function update(Role $role, Request $request)
    {
        $validatedData = $request->validate([
            'name'          => 'required|string|min:4|max:40|unique:roles,name,' . $role->id . ',id',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'nullable|string|exists:permissions,name',
        ]);
        $role->update(['name' => $validatedData['name']]);
        // update role permissions
        $role->syncPermissions($validatedData['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully');
    }
    //delete a role with its all permissions
    public function delete(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully');
    }
}
