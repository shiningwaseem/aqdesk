<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role')
            ->latest();

        if ($request->filled('q')) {
            $search = trim($request->q);

            $query->where(function ($q) use ($search) {
                $q->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'email',
                    'like',
                    '%' . $search . '%'
                );
            });
        }

        $users = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.users.index',
            compact('users')
        );
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();

        return view(
            'admin.users.edit',
            compact('user', 'roles')
        );
    }

    public function update(
        Request $request,
        User $user
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                Rule::unique(
                    'users',
                    'email'
                )->ignore($user->id),
            ],

            'role_id' => [
                'required',
                'exists:roles,id',
            ],
        ]);

        /*
         * Prevent administrator from accidentally
         * removing their own admin access.
         */
        if ($request->user()->id === $user->id) {
            $validated['role_id'] = $user->role_id;
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'User updated successfully.'
            );
    }

    public function toggleStatus(
        Request $request,
        User $user
    ) {
        /*
         * Administrator cannot deactivate
         * their own currently logged-in account.
         */
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'user' => 'You cannot deactivate your own account.',
            ]);
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        return back()->with(
            'success',
            $user->is_active
                ? 'User account activated successfully.'
                : 'User account deactivated successfully.'
        );
    }
}