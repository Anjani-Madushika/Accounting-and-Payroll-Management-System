<?php

namespace App\Http\Controllers;

use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Models\User;
use App\Support\ValidationRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const STAFF_ROLES = ['ACCOUNTANT', 'HR', 'USER'];

    private function checkAdmin(): void
    {
        $user = Auth::user();
        if (! $user->isAdmin() || $user->company_id === null || ! $user->hasPermission('users.manage')) {
            abort(403, 'Unauthorized. Admin access and user management permission required.');
        }
    }

    private function checkSameCompany(User $user): void
    {
        if ($user->isSuperAdmin() || $user->company_id === null || $user->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized. You cannot manage users from another company.');
        }
    }

    private function ensureManageableStaff(User $user): void
    {
        $this->checkSameCompany($user);

        if ($user->isAdmin()) {
            abort(403, 'Unauthorized. Admin accounts can only be managed by a Super Admin.');
        }
    }

    public function dashboard()
    {
        if (Auth::user()->isSuperAdmin()) {
            return app(SuperAdminDashboardController::class)->index();
        }

        $company = Auth::user()->company;

        return view('dashboard', compact('company'));
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $query = User::where('company_id', Auth::user()->company_id);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $company = Auth::user()->company;

        return view('users.index', compact('users', 'company'));
    }

    public function create()
    {
        $this->checkAdmin();

        return view('users.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ValidationRules::userEmail(),
            'password' => ValidationRules::password(required: true),
            'password_confirmation' => ['required', 'string'],
            'role' => ['required', Rule::in(self::STAFF_ROLES)],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ], ValidationRules::messages());

        User::create([
            'company_id' => Auth::user()->company_id,
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('users.index')->with('success', 'User added to your company successfully.');
    }

    public function edit(User $user)
    {
        $this->checkAdmin();
        $this->ensureManageableStaff($user);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->checkAdmin();
        $this->ensureManageableStaff($user);

        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ValidationRules::userEmail($user->id),
            'password' => ValidationRules::password(required: false),
            'role' => ['required', Rule::in(self::STAFF_ROLES)],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ];

        if ($request->filled('password')) {
            $rules['password_confirmation'] = ['required', 'string'];
        }

        $validated = $request->validate($rules, ValidationRules::messages());

        $data = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if ($user->status === 'INACTIVE' || ! empty($validated['password'])) {
            $user->invalidateSessions();
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->checkAdmin();
        $this->ensureManageableStaff($user);

        $validated = $request->validate([
            'password' => ValidationRules::password(required: true),
            'password_confirmation' => ['required', 'string'],
        ], ValidationRules::messages());

        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $user->invalidateSessions();

        return redirect()->route('users.index')
            ->with('success', "Password reset successfully for {$user->name}.");
    }

    private function updateUserStatus(User $user, string $status)
    {
        $this->checkAdmin();
        $this->ensureManageableStaff($user);

        $user->status = $status;
        $user->save();

        if ($status === 'INACTIVE') {
            $user->invalidateSessions();
        }

        return back()->with('success', "User status updated to {$user->status}.");
    }

    public function activate(User $user)
    {
        return $this->updateUserStatus($user, 'ACTIVE');
    }

    public function deactivate(User $user)
    {
        return $this->updateUserStatus($user, 'INACTIVE');
    }

    public function toggleStatus(User $user)
    {
        $nextStatus = $user->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';

        return $this->updateUserStatus($user, $nextStatus);
    }

    public function destroy(User $user)
    {
        $this->checkAdmin();
        $this->ensureManageableStaff($user);

        $user->invalidateSessions();
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
