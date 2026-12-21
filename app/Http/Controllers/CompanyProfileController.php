<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Support\ValidationRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    /**
     * Ensure the authenticated user is an active Company Admin with an assigned company
     * and permission to update the company profile.
     */
    private function authorizeCompanyAdmin(): Company
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdmin() || $user->company_id === null || ! $user->hasPermission('company.update')) {
            abort(403, 'Unauthorized. Company Admin access and company update permission required.');
        }

        $company = $user->company;
        if (! $company) {
            abort(403, 'Unauthorized. No company is assigned to your account.');
        }

        return $company;
    }

    /**
     * Display the Company Settings / Company Profile form.
     */
    public function edit(): View
    {
        $company = $this->authorizeCompanyAdmin();

        return view('company.profile', compact('company'));
    }

    /**
     * Update the authenticated Company Admin's company profile details and logo.
     */
    public function update(Request $request): RedirectResponse
    {
        $company = $this->authorizeCompanyAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ValidationRules::email(required: true),
            'phone' => ValidationRules::phone(required: true),
            'address' => ['required', 'string', 'min:3', 'max:255'],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ], array_merge(ValidationRules::messages(), [
            'name.required' => 'Please enter your company name.',
            'name.min' => 'Company name must be at least 2 characters.',
            'email.required' => 'Please enter the company email address.',
            'email.email' => 'Please enter a valid company email address (e.g., info@company.com).',
            'email.regex' => 'Please enter a valid company email address (e.g., info@company.com).',
            'address.min' => 'Company address must be at least 3 characters.',
        ]));

        $oldLogoPath = $company->logo_path;
        $newLogoPath = null;

        if ($request->hasFile('logo')) {
            $newLogoPath = Storage::disk('public')->putFile('company-logos', $request->file('logo'));
        }

        $removeLogo = $request->boolean('remove_logo') && $newLogoPath === null;

        $logoPath = $oldLogoPath;
        if ($newLogoPath !== null) {
            $logoPath = $newLogoPath;
        } elseif ($removeLogo) {
            $logoPath = null;
        }

        try {
            $company->update([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'phone' => trim($validated['phone']),
                'address' => trim($validated['address']),
                'website' => ! empty($validated['website']) ? trim($validated['website']) : null,
                'logo_path' => $logoPath,
            ]);
        } catch (\Throwable $e) {
            if ($newLogoPath !== null) {
                Storage::disk('public')->delete($newLogoPath);
            }

            throw $e;
        }

        if ($oldLogoPath && ($newLogoPath !== null || $removeLogo) && $oldLogoPath !== $logoPath) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return redirect()->route('company.profile.edit')
            ->with('success', 'Company profile updated successfully.');
    }
}
