<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller implements HasMiddleware
{
    //Spatie’s PermissionMiddleware
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('view permissions'), only: ['index']),
            new Middleware(PermissionMiddleware::using('create permissions'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('edit permissions'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('delete permissions'), only: ['destroy']),
        ];
    }
    //show all permissions
    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'ASC')->paginate(10);
        return view('permissions.index', [
            'permissions' => $permissions,
        ]);
    }
    //show create permission page
    public function create()
    {
        return view('permissions.create');
    }
    //store a permission in db
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:permissions,name|min:4|max:40|string',
        ]);
        Permission::create($validatedData);
        return redirect()->route('permissions.index')->with('success', 'Permission created successfully');
    }
    //show edit permission page
    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }
    //update a permission
    public function update(Permission $permission, Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|min:4|max:40|string|unique:permissions,name,' . $permission->id,
        ]);
        $permission->update($validatedData);
        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully');
    }
    //delete a permission
    public function delete(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully');
    }
}
