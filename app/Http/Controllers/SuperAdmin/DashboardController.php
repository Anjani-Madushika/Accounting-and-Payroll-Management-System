<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCompanies = Company::count();
        $activeCompanies = Company::where('status', 'ACTIVE')->count();
        $suspendedCompanies = Company::where('status', 'INACTIVE')->count();
        $totalCompanyAdmins = User::where('role', User::ROLE_ADMIN)->count();

        $recentCompanies = Company::withCount([
            'users',
            'users as admins_count' => fn ($q) => $q->where('role', User::ROLE_ADMIN),
        ])->latest()->take(6)->get();

        return view('super-admin.dashboard', compact(
            'totalCompanies',
            'activeCompanies',
            'suspendedCompanies',
            'totalCompanyAdmins',
            'recentCompanies'
        ));
    }
}
