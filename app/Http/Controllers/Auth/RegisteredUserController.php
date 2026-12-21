<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Support\ValidationRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the public Company Registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming public Company + Initial Admin registration request.
     * Guests are signed in as the new Company Admin and sent to the Company Admin Dashboard;
     * if submitted by a signed-in Super Admin, they remain signed in and return to the Super Admin Dashboard.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'min:2', 'max:150'],
            'registration_number' => ['required', 'string', 'min:2', 'max:100', Rule::unique('companies', 'registration_number')],
            'company_email' => ValidationRules::email(required: true),
            'company_phone' => ValidationRules::phone(required: true),
            'company_address' => ['required', 'string', 'min:3', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'admin_name' => ['required', 'string', 'min:2', 'max:100'],
            'admin_email' => ValidationRules::userEmail(),
            'admin_phone' => ValidationRules::phone(required: true),
            'password' => ValidationRules::password(required: true),
            'password_confirmation' => ['required', 'string', 'same:password'],
        ], ValidationRules::messages());

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = Storage::disk('public')->putFile('company-logos', $request->file('logo'));
        }

        try {
            [$company, $admin] = DB::transaction(function () use ($validated, $logoPath) {
                $company = Company::create([
                    'name' => trim($validated['company_name']),
                    'registration_number' => strtoupper(trim($validated['registration_number'])),
                    'email' => strtolower(trim($validated['company_email'])),
                    'phone' => trim($validated['company_phone']),
                    'address' => trim($validated['company_address']),
                    'logo_path' => $logoPath,
                    'status' => 'ACTIVE',
                ]);

                $admin = User::create([
                    'company_id' => $company->id,
                    'name' => trim($validated['admin_name']),
                    'email' => strtolower(trim($validated['admin_email'])),
                    'phone' => trim($validated['admin_phone']),
                    'password' => Hash::make($validated['password']),
                    'role' => User::ROLE_ADMIN,
                    'status' => 'ACTIVE',
                ]);

                return [$company, $admin];
            });
        } catch (\Throwable $e) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }

            throw $e;
        }

        if (Auth::check() && Auth::user()?->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard')->with(
                'success',
                "Company \"{$company->name}\" and its Company Admin account were created successfully."
            );
        }

        Auth::login($admin);
        $request->session()->regenerate();
        $request->session()->put([
            'session_user_id' => $admin->id,
            'session_version' => (int) ($admin->session_version ?? 1),
        ]);

        return redirect()->route('dashboard')->with(
            'success',
            "Welcome, {$admin->name}! Company \"{$company->name}\" has been registered."
        );
    }
}
