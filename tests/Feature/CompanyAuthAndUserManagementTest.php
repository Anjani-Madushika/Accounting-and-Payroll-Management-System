<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CompanyAuthAndUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_render_create_account_registration_ui(): void
    {
        $landing = $this->get('/');
        $landing->assertOk();
        $landing->assertSee('CoreLedger');
        $landing->assertSee('Home');
        $landing->assertSee('Smart Accounting &amp; Payroll for', false);

        $login = $this->get('/login');
        $login->assertOk();
        $login->assertSee('CoreLedger');
        $login->assertSee('Home');
        $login->assertDontSee('Back to CoreLedger Home');
        $login->assertDontSee('Back to CrestLedger Home');
        $login->assertSee('Email');
        $login->assertSee('Password');
        $login->assertSee('Remember me');
        $login->assertSee('Log in');
        $login->assertSee('Forgot your password?');
        $login->assertSee('data-toggle-password="password"', false);
        $login->assertSee('data-eye-hidden', false);
        $login->assertSee('Register Company');
        $login->assertSee(route('register'), false);

        $register = $this->get('/register');
        $register->assertOk();
        $register->assertSee('Register Company');
        $register->assertSee('Company Name');
        $register->assertSee('Company Registration Number');
        $register->assertSee('Company Email');
        $register->assertSee('Admin Full Name');
        $register->assertSee('Admin Email');
        $register->assertSee('Password');
        $register->assertSee('Confirm Password');
        $register->assertDontSee('Super Admin Dashboard');
    }

    public function test_create_account_registration_validates_fields(): void
    {
        $this->post('/register', [
            'company_name' => '',
            'registration_number' => '',
            'company_email' => 'invalid-email',
            'company_phone' => '',
            'company_address' => '',
            'admin_name' => '',
            'admin_email' => 'bad-admin-email',
            'admin_phone' => '',
            'password' => '123',
            'password_confirmation' => '456',
        ])->assertSessionHasErrors([
            'company_name',
            'registration_number',
            'company_email',
            'company_phone',
            'company_address',
            'admin_name',
            'admin_email',
            'admin_phone',
            'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseCount('companies', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_company_admin_can_add_users_and_added_users_cannot_see_or_access_user_management(): void
    {
        $company = Company::create(['name' => 'Beta Corp', 'status' => 'ACTIVE']);
        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Beta Admin',
            'email' => 'admin@beta.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        // Admin sees User Management tab, but NOT the Add Company User button on dashboard
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('CoreLedger')
            ->assertSee('User Management')
            ->assertSee('Beta Corp')
            ->assertDontSee('+ Add Company User')
            ->assertDontSee('AccuPay');

        // Create user page does not render password checklist lines
        $this->actingAs($admin)
            ->get('/users/create')
            ->assertOk()
            ->assertDontSee('data-strength-list', false);

        // Admin adds an Accountant user
        $createResponse = $this->actingAs($admin)->post('/users', [
            'name' => 'Kamal Accountant',
            'email' => 'kamal@beta.lk',
            'role' => 'ACCOUNTANT',
            'status' => 'ACTIVE',
            'password' => 'UserPass@123',
            'password_confirmation' => 'UserPass@123',
        ]);

        $createResponse->assertRedirect('/users');

        $addedUser = User::where('email', 'kamal@beta.lk')->first();
        $this->assertNotNull($addedUser);
        $this->assertSame($company->id, $addedUser->company_id);
        $this->assertSame('ACCOUNTANT', $addedUser->role);

        // Admin cannot create another ADMIN via add user
        $this->actingAs($admin)->post('/users', [
            'name' => 'Fake Admin',
            'email' => 'fake@beta.lk',
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
            'password' => 'UserPass@123',
            'password_confirmation' => 'UserPass@123',
        ])->assertSessionHasErrors('role');

        // Added user logs in: does NOT see User Management tab and is forbidden from /users routes
        $this->actingAs($addedUser)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Beta Corp')
            ->assertDontSee('User Management')
            ->assertDontSee('+ Add Company User');

        $this->actingAs($addedUser)->get('/users')->assertForbidden();
        $this->actingAs($addedUser)->get('/users/create')->assertForbidden();
        $this->actingAs($addedUser)->post('/users', [])->assertForbidden();
        $this->actingAs($addedUser)->get("/users/{$admin->id}/edit")->assertForbidden();
        $this->actingAs($addedUser)->put("/users/{$admin->id}", [])->assertForbidden();
        $this->actingAs($addedUser)->patch("/users/{$admin->id}/toggle-status")->assertForbidden();
        $this->actingAs($addedUser)->delete("/users/{$admin->id}")->assertForbidden();
    }

    public function test_company_isolation_prevents_admin_from_managing_other_company_users(): void
    {
        $companyA = Company::create(['name' => 'Company A', 'status' => 'ACTIVE']);
        $companyB = Company::create(['name' => 'Company B', 'status' => 'ACTIVE']);

        $adminA = User::create([
            'company_id' => $companyA->id,
            'name' => 'Admin A',
            'email' => 'admin@companya.com',
            'password' => Hash::make('AdminPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $userB = User::create([
            'company_id' => $companyB->id,
            'name' => 'Staff B',
            'email' => 'staff@companyb.com',
            'password' => Hash::make('UserPass@123'),
            'role' => 'HR',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($adminA)
            ->get('/users')
            ->assertOk()
            ->assertSee('Admin A')
            ->assertDontSee('Staff B');

        $this->actingAs($adminA)->get("/users/{$userB->id}/edit")->assertForbidden();
        $this->actingAs($adminA)->put("/users/{$userB->id}", [
            'name' => 'Hacked',
            'email' => 'staff@companyb.com',
            'role' => 'HR',
            'status' => 'ACTIVE',
        ])->assertForbidden();
        $this->actingAs($adminA)->patch("/users/{$userB->id}/toggle-status")->assertForbidden();
        $this->actingAs($adminA)->delete("/users/{$userB->id}")->assertForbidden();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $company = Company::create(['name' => 'Gamma Ltd', 'status' => 'ACTIVE']);
        User::create([
            'company_id' => $company->id,
            'name' => 'Inactive Staff',
            'email' => 'inactive@gamma.lk',
            'password' => Hash::make('UserPass@123'),
            'role' => 'USER',
            'status' => 'INACTIVE',
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@gamma.lk',
            'password' => 'UserPass@123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_dashboard_renders_only_welcome_banner(): void
    {
        $company = Company::create(['name' => 'Delta Co', 'status' => 'ACTIVE']);
        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Delta Admin',
            'email' => 'admin@delta.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Welcome back, Delta Admin')
            ->assertDontSee('Manage Team')
            ->assertDontSee('Invite Member')
            ->assertDontSee('My Profile')
            ->assertDontSee('Company Users')
            ->assertDontSee('Organization Profile')
            ->assertDontSee('CoreLedger Modules');
    }

    public function test_admin_can_reset_user_password_via_modal_endpoint_with_company_isolation(): void
    {
        $companyA = Company::create(['name' => 'Company A', 'status' => 'ACTIVE']);
        $companyB = Company::create(['name' => 'Company B', 'status' => 'ACTIVE']);

        $adminA = User::create([
            'company_id' => $companyA->id,
            'name' => 'Admin A',
            'email' => 'admin@companya.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $staffA = User::create([
            'company_id' => $companyA->id,
            'name' => 'Staff A',
            'email' => 'staff@companya.lk',
            'password' => Hash::make('OldPass@123'),
            'role' => 'ACCOUNTANT',
            'status' => 'ACTIVE',
        ]);

        $staffB = User::create([
            'company_id' => $companyB->id,
            'name' => 'Staff B',
            'email' => 'staff@companyb.lk',
            'password' => Hash::make('OtherPass@123'),
            'role' => 'HR',
            'status' => 'ACTIVE',
        ]);

        // User management view includes Reset Password button and modal
        $this->actingAs($adminA)
            ->get('/users')
            ->assertOk()
            ->assertSee('Reset Password')
            ->assertSee('reset-password-modal');

        // Validation failure on weak/mismatched password
        $this->actingAs($adminA)
            ->patch("/users/{$staffA->id}/reset-password", [
                'reset_user_id' => $staffA->id,
                'password' => 'weak',
                'password_confirmation' => 'mismatch',
            ])
            ->assertSessionHasErrors(['password']);

        // Valid password reset for same-company user
        $this->actingAs($adminA)
            ->patch("/users/{$staffA->id}/reset-password", [
                'reset_user_id' => $staffA->id,
                'password' => 'NewStrong@123',
                'password_confirmation' => 'NewStrong@123',
            ])
            ->assertRedirect('/users');

        $staffA->refresh();
        $this->assertTrue(Hash::check('NewStrong@123', $staffA->password));

        // Admin A cannot reset Staff B's password
        $this->actingAs($adminA)
            ->patch("/users/{$staffB->id}/reset-password", [
                'password' => 'NewStrong@123',
                'password_confirmation' => 'NewStrong@123',
            ])
            ->assertForbidden();

        // Non-admin staff cannot reset passwords
        $this->actingAs($staffA)
            ->patch("/users/{$adminA->id}/reset-password", [
                'password' => 'NewStrong@123',
                'password_confirmation' => 'NewStrong@123',
            ])
            ->assertForbidden();
    }

    public function test_admin_cannot_modify_any_admin_account_but_can_edit_or_delete_staff_in_user_management(): void
    {
        $company = Company::create(['name' => 'Omega Pvt Ltd', 'status' => 'ACTIVE']);
        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Omega Admin',
            'email' => 'admin@omega.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $coAdmin = User::create([
            'company_id' => $company->id,
            'name' => 'Second Omega Admin',
            'email' => 'admin2@omega.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $staff = User::create([
            'company_id' => $company->id,
            'name' => 'Omega Staff',
            'email' => 'staff@omega.lk',
            'password' => Hash::make('staffpass1'),
            'role' => 'USER',
            'status' => 'ACTIVE',
        ]);

        // Dashboard and User Management do not expose Edit Profile or Admin management controls
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Edit Profile');

        $this->actingAs($admin)
            ->get('/users')
            ->assertOk()
            ->assertSee('Managed by Super Admin')
            ->assertDontSee(route('users.edit', $admin), false)
            ->assertDontSee(route('users.edit', $coAdmin), false);

        // Company Admin cannot edit, reset password, change status, or delete self or another Company Admin
        foreach ([$admin, $coAdmin] as $targetAdmin) {
            $this->actingAs($admin)->get("/users/{$targetAdmin->id}/edit")->assertForbidden();
            $this->actingAs($admin)->put("/users/{$targetAdmin->id}", [
                'name' => 'Tampered Admin',
                'email' => 'tampered@omega.lk',
                'role' => 'ADMIN',
                'status' => 'ACTIVE',
            ])->assertForbidden();
            $this->actingAs($admin)->patch("/users/{$targetAdmin->id}/reset-password", [
                'password' => 'NewPass@123',
                'password_confirmation' => 'NewPass@123',
            ])->assertForbidden();
            $this->actingAs($admin)->patch("/users/{$targetAdmin->id}/activate")->assertForbidden();
            $this->actingAs($admin)->patch("/users/{$targetAdmin->id}/deactivate")->assertForbidden();
            $this->actingAs($admin)->patch("/users/{$targetAdmin->id}/toggle-status")->assertForbidden();
            $this->actingAs($admin)->delete("/users/{$targetAdmin->id}")->assertForbidden();
        }

        // Company Admin also cannot modify own Admin account via Breeze /profile or /password routes
        $this->actingAs($admin)->get('/profile')->assertForbidden();
        $this->actingAs($admin)->patch('/profile', [
            'name' => 'Tampered Admin',
            'email' => 'tampered@omega.lk',
        ])->assertForbidden();
        $this->actingAs($admin)->delete('/profile', ['password' => 'AdminPass@123'])->assertForbidden();
        $this->actingAs($admin)->put('/password', [
            'current_password' => 'AdminPass@123',
            'password' => 'NewPass@123',
            'password_confirmation' => 'NewPass@123',
        ])->assertForbidden();

        $admin->refresh();
        $coAdmin->refresh();
        $this->assertSame('Omega Admin', $admin->name);
        $this->assertSame('admin@omega.lk', $admin->email);
        $this->assertTrue(Hash::check('AdminPass@123', $admin->password));
        $this->assertSame('Second Omega Admin', $coAdmin->name);

        // Admin can still edit and delete non-admin staff
        $this->actingAs($admin)
            ->get("/users/{$staff->id}/edit")
            ->assertOk()
            ->assertSee('Edit Team Member');

        $this->actingAs($admin)
            ->put("/users/{$staff->id}", [
                'name' => 'Omega Staff Updated',
                'email' => 'staff.updated@omega.lk',
                'role' => 'HR',
                'status' => 'INACTIVE',
            ])
            ->assertRedirect('/users');

        $staff->refresh();
        $this->assertSame('Omega Staff Updated', $staff->name);
        $this->assertSame('staff.updated@omega.lk', $staff->email);
        $this->assertSame('HR', $staff->role);
        $this->assertSame('INACTIVE', $staff->status);

        // Admin deletes non-admin staff
        $this->actingAs($admin)
            ->delete("/users/{$staff->id}")
            ->assertRedirect('/users');

        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_password_only_requires_minimum_eight_characters(): void
    {
        $company = Company::create(['name' => 'Simple Co', 'status' => 'ACTIVE']);
        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Simple Admin',
            'email' => 'simple@co.lk',
            'password' => Hash::make('abcdefgh'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        // Fewer than 8 characters should fail
        $this->actingAs($admin)->post('/users', [
            'name' => 'Too Short',
            'email' => 'short@co.lk',
            'role' => 'USER',
            'status' => 'ACTIVE',
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ])->assertSessionHasErrors('password');

        // 8 digits without letters or symbols should pass on user creation & password reset
        $this->actingAs($admin)->post('/users', [
            'name' => 'Staff Simple',
            'email' => 'staff@co.lk',
            'role' => 'USER',
            'status' => 'ACTIVE',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertRedirect('/users');

        $staff = User::where('email', 'staff@co.lk')->firstOrFail();

        $this->actingAs($admin)->patch("/users/{$staff->id}/reset-password", [
            'password' => 'simplepw',
            'password_confirmation' => 'simplepw',
        ])->assertRedirect('/users');

        $staff->refresh();
        $this->assertTrue(Hash::check('simplepw', $staff->password));
    }

    public function test_explicit_activate_and_deactivate_actions_set_expected_status(): void
    {
        $companyA = Company::create(['name' => 'Status Co', 'status' => 'ACTIVE']);
        $companyB = Company::create(['name' => 'Other Co', 'status' => 'ACTIVE']);

        $admin = User::create([
            'company_id' => $companyA->id,
            'name' => 'Status Admin',
            'email' => 'admin@status.lk',
            'password' => Hash::make('password1'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $staff = User::create([
            'company_id' => $companyA->id,
            'name' => 'Status Staff',
            'email' => 'staff@status.lk',
            'password' => Hash::make('password1'),
            'role' => 'ACCOUNTANT',
            'status' => 'ACTIVE',
        ]);

        $otherStaff = User::create([
            'company_id' => $companyB->id,
            'name' => 'Other Staff',
            'email' => 'other@status.lk',
            'password' => Hash::make('password1'),
            'role' => 'USER',
            'status' => 'ACTIVE',
        ]);

        // Active user shows Deactivate button; after deactivating, shows Activate button
        $this->actingAs($admin)
            ->get('/users')
            ->assertOk()
            ->assertSee('Deactivate')
            ->assertDontSee('users/' . $staff->id . '/activate');

        // Deactivate sets INACTIVE (and calling twice keeps it INACTIVE)
        $this->actingAs($admin)->patch("/users/{$staff->id}/deactivate")->assertRedirect();
        $this->assertSame('INACTIVE', $staff->fresh()->status);

        $this->actingAs($admin)
            ->get('/users')
            ->assertOk()
            ->assertSee('Activate')
            ->assertDontSee('users/' . $staff->id . '/deactivate');

        $this->actingAs($admin)->patch("/users/{$staff->id}/deactivate")->assertRedirect();
        $this->assertSame('INACTIVE', $staff->fresh()->status);

        // Activate sets ACTIVE (and calling twice keeps it ACTIVE)
        $this->actingAs($admin)->patch("/users/{$staff->id}/activate")->assertRedirect();
        $this->assertSame('ACTIVE', $staff->fresh()->status);

        $this->actingAs($admin)->patch("/users/{$staff->id}/activate")->assertRedirect();
        $this->assertSame('ACTIVE', $staff->fresh()->status);

        // Company isolation and role authorization
        $this->actingAs($admin)->patch("/users/{$otherStaff->id}/deactivate")->assertForbidden();
        $this->actingAs($admin)->patch("/users/{$otherStaff->id}/activate")->assertForbidden();
        $this->actingAs($staff)->patch("/users/{$admin->id}/deactivate")->assertForbidden();
    }

    public function test_forgot_password_uses_standard_breeze_reset_link_flow(): void
    {
        $company = Company::create(['name' => 'Reset Co', 'status' => 'ACTIVE']);
        User::create([
            'company_id' => $company->id,
            'name' => 'Reset User',
            'email' => 'reset@co.lk',
            'password' => Hash::make('OldPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $this->get('/forgot-password')->assertOk();

        config(['mail.default' => 'log']);
        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => 'reset@co.lk',
        ]);

        $response->assertRedirect('/forgot-password');
        $response->assertSessionHas('status');
    }

    public function test_authenticated_user_can_still_open_login_and_register_pages(): void
    {
        $company = Company::create(['name' => 'Open Auth Co', 'status' => 'ACTIVE']);
        $user = User::create([
            'company_id' => $company->id,
            'name' => 'Logged In Admin',
            'email' => 'logged@co.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($user)->get('/login')->assertOk()->assertSee('Log in');
        $this->actingAs($user)->get('/register')->assertOk()->assertSee('Register Company');
    }
}
