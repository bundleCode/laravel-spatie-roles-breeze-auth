<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    //Spatie’s PermissionMiddleware
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('view users'), only: ['index']),
            new Middleware(PermissionMiddleware::using('create users'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('edit users'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('delete users'), only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the user.
     */
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(10); //spatie has already defined relationships roles() & permissions()
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('users.create', ['roles' => Role::latest()->get()]);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'     => 'required|string|min:4|max:50',
            'email'    => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:8',
            'roles'    => 'required|array',
            'roles.*'  => 'required|string|exists:roles,name',
        ]);

        $user = User::create([
            'name'     => $validatedData['name'],
            'email'    => $validatedData['email'],
            'password' => Hash::make('12345678'),
        ]);
        // Assign roles
        $user->syncRoles($validatedData['roles']);

        return redirect()->route('users.index')->with('success', 'User created successfully');

    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('users.edit', [
            'roles'    => Role::latest()->get(),
            'user'     => $user,
            'hasRoles' => $user->roles->pluck('name'),
        ]);
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name'     => 'required|string|min:4|max:50',
            'email'    => 'required|email|unique:users,email,' . $user->id . ',id',
            'password' => 'nullable|string|min:8',
            'roles'    => 'required|array',
            'roles.*'  => 'required|string|exists:roles,name',
        ]);

        $user->update([
            'name'  => $validatedData['name'],
            'email' => $validatedData['email'],
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($validatedData['password']),
            ]);
        }
        // update user roles
        $user->syncRoles($validatedData['roles'] ?? []);

        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }
}
