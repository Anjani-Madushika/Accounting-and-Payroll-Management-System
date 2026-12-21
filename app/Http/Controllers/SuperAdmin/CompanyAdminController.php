<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Support\ValidationRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyAdminController extends Controller
{
    private function ensureCompanyAdmin(User $user, bool $allowSelfSuperAdmin = false): void
    {
        if ($allowSelfSuperAdmin && $user->isSuperAdmin() && $user->id === Auth::id()) {
            return;
        }

        if (! $user->isAdmin()) {
            abort(404);
        }
    }

    public function index(Request $request): View
    {
        $query = User::query()
            ->with('company')
            ->where(function ($q) {
                $q->where('role', User::ROLE_ADMIN)
                    ->orWhere(function ($sub) {
                        $sub->where('role', User::ROLE_SUPER_ADMIN)
                            ->where('id', Auth::id());
                    });
            });

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('company_id') && is_numeric($request->company_id)) {
            $query->where('company_id', (int) $request->company_id);
        }

        if ($request->filled('status') && in_array($request->status, ['ACTIVE', 'INACTIVE'], true)) {
            $query->where('status', $request->status);
        }

        $admins = $query
            ->orderByRaw('CASE WHEN role = ? THEN 0 ELSE 1 END', [User::ROLE_SUPER_ADMIN])
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $companies = Company::orderBy('name')->get(['id', 'name']);

        $sessionCounts = User::activeSessionCountsFor($admins->getCollection()->pluck('id')->all());

        return view('super-admin.company-admins.index', compact('admins', 'companies', 'sessionCounts'));
    }

    public function create(Request $request): View
    {
        $companies = Company::orderBy('name')->get(['id', 'name', 'status']);
        $preselectedCompanyId = $request->integer('company_id') ?: null;

        return view('super-admin.company-admins.create', compact('companies', 'preselectedCompanyId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_id' => ['required', 'integer', Rule::exists('companies', 'id')],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ValidationRules::userEmail(),
            'phone' => ValidationRules::phone(required: true),
            'password' => ValidationRules::password(required: true),
            'password_confirmation' => ['required', 'string', 'same:password'],
            'status' => ['nullable', Rule::in(['ACTIVE', 'INACTIVE'])],
        ], array_merge(ValidationRules::messages(), [
            'company_id.required' => 'Please select a company for this Company Admin.',
        ]));

        $admin = User::create([
            'company_id' => (int) $validated['company_id'],
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim($validated['phone']),
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_ADMIN,
            'status' => $validated['status'] ?? 'ACTIVE',
        ]);

        return redirect()->route('super-admin.company-admins.index')
            ->with('success', "Company Admin \"{$admin->name}\" created successfully.");
    }

    public function edit(User $user): View
    {
        $this->ensureCompanyAdmin($user, allowSelfSuperAdmin: true);
        $companies = Company::orderBy('name')->get(['id', 'name', 'status']);

        return view('super-admin.company-admins.edit', compact('user', 'companies'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureCompanyAdmin($user, allowSelfSuperAdmin: true);

        $isSelfSuperAdmin = $user->isSuperAdmin() && $user->id === Auth::id();

        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ValidationRules::userEmail($user->id),
            'phone' => ValidationRules::phone(required: ! $isSelfSuperAdmin),
            'password' => ValidationRules::password(required: false),
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ];

        if (! $isSelfSuperAdmin) {
            $rules['company_id'] = ['required', 'integer', Rule::exists('companies', 'id')];
        }

        if ($request->filled('password')) {
            $rules['password_confirmation'] = ['required', 'string', 'same:password'];
        }

        $validated = $request->validate($rules, array_merge(ValidationRules::messages(), [
            'company_id.required' => 'Please select a company for this Company Admin.',
        ]));

        if ($isSelfSuperAdmin && $validated['status'] === 'INACTIVE') {
            return back()->withErrors(['status' => 'You cannot deactivate your own account.'])->withInput();
        }

        $data = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
            'status' => $validated['status'],
        ];

        if (! $isSelfSuperAdmin) {
            $data['company_id'] = (int) $validated['company_id'];
        }

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if (! $isSelfSuperAdmin && ($user->status === 'INACTIVE' || ! empty($validated['password']))) {
            $user->invalidateSessions();
        }

        $label = $isSelfSuperAdmin ? 'Super Admin' : 'Company Admin';

        return redirect()->route('super-admin.company-admins.index')
            ->with('success', "{$label} \"{$user->name}\" updated successfully.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $this->ensureCompanyAdmin($user);

        $validated = $request->validate([
            'password' => ValidationRules::password(required: true),
            'password_confirmation' => ['required', 'string', 'same:password'],
        ], ValidationRules::messages());

        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $user->invalidateSessions();

        return back()->with('success', "Password reset successfully for {$user->name}.");
    }

    public function activate(User $user): RedirectResponse
    {
        return $this->updateStatus($user, 'ACTIVE');
    }

    public function deactivate(User $user): RedirectResponse
    {
        return $this->updateStatus($user, 'INACTIVE');
    }

    private function updateStatus(User $user, string $status): RedirectResponse
    {
        $this->ensureCompanyAdmin($user);

        $user->status = $status;
        $user->save();

        if ($status === 'INACTIVE') {
            $user->invalidateSessions();
        }

        return back()->with('success', "{$user->name} status updated to {$status}.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureCompanyAdmin($user);

        $adminName = $user->name;
        $user->invalidateSessions();
        $user->delete();

        return redirect()->route('super-admin.company-admins.index')
            ->with('success', "Company Admin \"{$adminName}\" deleted successfully.");
    }
}
