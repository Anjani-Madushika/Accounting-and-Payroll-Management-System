<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Support\ValidationRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $user = Auth::user();

        return view('super-admin.profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ValidationRules::userEmail($user->id),
            'password' => ValidationRules::password(required: false),
        ];

        if ($request->filled('password')) {
            $rules['password_confirmation'] = ['required', 'string'];
        }

        $validated = $request->validate($rules, ValidationRules::messages());

        $data = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('super-admin.profile.edit')
            ->with('success', 'Super Admin profile updated successfully.');
    }
}
