<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $query = Company::query()->withCount([
            'users',
            'users as active_users_count' => fn ($q) => $q->where('status', 'ACTIVE'),
            'users as admins_count' => fn ($q) => $q->where('role', User::ROLE_ADMIN),
        ]);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['ACTIVE', 'INACTIVE'], true)) {
            $query->where('status', $request->status);
        }

        $companies = $query->latest()->paginate(10)->withQueryString();

        return view('super-admin.companies.index', compact('companies'));
    }

    public function show(Company $company): View
    {
        $company->loadCount([
            'users',
            'users as active_users_count' => fn ($q) => $q->where('status', 'ACTIVE'),
            'users as admins_count' => fn ($q) => $q->where('role', User::ROLE_ADMIN),
        ]);

        $users = $company->users()->latest()->paginate(10);

        return view('super-admin.companies.show', compact('company', 'users'));
    }

    public function activate(Company $company): RedirectResponse
    {
        return $this->updateStatus($company, 'ACTIVE');
    }

    public function deactivate(Company $company): RedirectResponse
    {
        return $this->updateStatus($company, 'INACTIVE');
    }

    private function updateStatus(Company $company, string $status): RedirectResponse
    {
        $company->status = $status;
        $company->save();

        if ($status === 'INACTIVE') {
            $this->terminateCompanySessions($company);
        }

        return back()->with('success', "Company \"{$company->name}\" is now {$status}.");
    }

    public function destroy(Company $company): RedirectResponse
    {
        $companyName = $company->name;
        $logoPath = $company->logo_path;
        $this->terminateCompanySessions($company);
        $company->delete();

        if ($logoPath) {
            Storage::disk('public')->delete($logoPath);
        }

        return redirect()->route('super-admin.companies.index')
            ->with('success', "Company \"{$companyName}\" and its associated accounts were deleted.");
    }

    private function terminateCompanySessions(Company $company): void
    {
        $users = $company->users()->get();

        foreach ($users as $user) {
            $user->invalidateSessions();
        }
    }
}
