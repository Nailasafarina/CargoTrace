<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of platform users for Administrator management.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403, 'Administrator privilege required.');

        $query = User::withCount(['shipments', 'createdShipments']);

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('role')->orderBy('name')->paginate(15)->withQueryString();

        $roleCounts = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'operator' => User::where('role', 'operator')->count(),
            'customer' => User::where('role', 'customer')->count(),
        ];

        return view('admin.users.index', compact('users', 'roleCounts'));
    }

    /**
     * Store a newly created user account.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403, 'Administrator privilege required.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'operator', 'customer'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::record(
            action: 'USER_CREATED',
            entityType: 'User',
            entityId: $user->id,
            oldValues: null,
            newValues: [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        );

        return redirect()->route('admin.users.index')
            ->with('status', __('common.flash.user_created', ['name' => $user->name, 'role' => __('common.roles.'.$user->role)]));
    }

    /**
     * Update a user's assigned RBAC role.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403, 'Administrator privilege required.');

        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'operator', 'customer'])],
        ]);

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        AuditLog::record(
            action: 'USER_ROLE_UPDATED',
            entityType: 'User',
            entityId: $user->id,
            oldValues: ['role' => $oldRole],
            newValues: ['role' => $user->role]
        );

        return redirect()->route('admin.users.index')
            ->with('status', __('common.flash.user_role_updated', ['name' => $user->name, 'role' => __('common.roles.'.$user->role)]));
    }
}
