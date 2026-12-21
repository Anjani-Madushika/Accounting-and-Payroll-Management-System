<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuperAdminGovernanceTest extends TestCase
{
    use RefreshDatabase;

    private function createSuperAdmin(array $overrides = []): User
    {
        return User::create(array_merge([
            'company_id' => null,
            'name' => 'Platform Super Admin',
            'email' => 'superadmin@coreledger.com',
            'password' => Hash::make('SuperPass@123'),
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'ACTIVE',
        ], $overrides));
    }

    public function test_super_admin_can_login_and_view_four_kpi_summary_cards_only(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $activeOne = Company::create(['name' => 'Active One', 'status' => 'ACTIVE']);
        $activeTwo = Company::create(['name' => 'Active Two', 'status' => 'ACTIVE']);
        $suspendedOne = Company::create(['name' => 'Suspended One', 'status' => 'INACTIVE']);

        // 2 Company Admins + 1 Staff + 1 Super Admin
        User::create([
            'company_id' => $activeOne->id,
            'name' => 'Admin One',
            'email' => 'admin1@one.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => User::ROLE_ADMIN,
            'status' => 'ACTIVE',
        ]);
        User::create([
            'company_id' => $activeTwo->id,
            'name' => 'Admin Two',
            'email' => 'admin2@two.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => User::ROLE_ADMIN,
            'status' => 'ACTIVE',
        ]);
        User::create([
            'company_id' => $suspendedOne->id,
            'name' => 'Accountant Three',
            'email' => 'acc@three.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => User::ROLE_ACCOUNTANT,
            'status' => 'ACTIVE',
        ]);

        $login = $this->post('/login', [
            'email' => 'superadmin@coreledger.com',
            'password' => 'SuperPass@123',
        ]);

        $login->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($superAdmin);

        $response = $this->actingAs($superAdmin)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Super Admin Dashboard')
            ->assertSee('Total Companies')
            ->assertSee('Active Companies')
            ->assertSee('Suspended Companies')
            ->assertSee('Total Company Admins')
            ->assertSee('>3<', false) // Total Companies = 3
            ->assertSee('>2<', false) // Active Companies = 2 & Total Company Admins = 2
            ->assertSee('>1<', false) // Suspended Companies = 1
            ->assertSee('Companies')
            ->assertSee('Company Admins')
            ->assertDontSee('Platform Command Center')
            ->assertDontSee('All Users &amp; Admins', false)
            ->assertDontSee('Audit Logs')
            ->assertDontSee('System &amp; Sessions', false);
    }

    public function test_non_super_admins_are_forbidden_from_super_admin_routes(): void
    {
        $company = Company::create(['name' => 'Restricted Co', 'status' => 'ACTIVE']);
        $companyAdmin = User::create([
            'company_id' => $company->id,
            'name' => 'Regular Admin',
            'email' => 'admin@restricted.lk',
            'password' => Hash::make('AdminPass@123'),
            'role' => User::ROLE_ADMIN,
            'status' => 'ACTIVE',
        ]);
        $accountant = User::create([
            'company_id' => $company->id,
            'name' => 'Accountant User',
            'email' => 'acc@restricted.lk',
            'password' => Hash::make('AccPass@123'),
            'role' => User::ROLE_ACCOUNTANT,
            'status' => 'ACTIVE',
        ]);

        foreach ([$companyAdmin, $accountant] as $actor) {
            $this->actingAs($actor)->get('/super-admin/dashboard')->assertForbidden();
            $this->actingAs($actor)->get('/super-admin/companies')->assertForbidden();
            $this->actingAs($actor)->get("/super-admin/companies/{$company->id}")->assertForbidden();
            $this->actingAs($actor)->patch("/super-admin/companies/{$company->id}/activate")->assertForbidden();
            $this->actingAs($actor)->patch("/super-admin/companies/{$company->id}/deactivate")->assertForbidden();
            $this->actingAs($actor)->delete("/super-admin/companies/{$company->id}")->assertForbidden();
            $this->actingAs($actor)->get('/super-admin/company-admins')->assertForbidden();
            $this->actingAs($actor)->get('/super-admin/company-admins/create')->assertForbidden();
            $this->actingAs($actor)->post('/super-admin/company-admins', [])->assertForbidden();
            $this->actingAs($actor)->get('/super-admin/profile')->assertForbidden();
        }
    }

    public function test_super_admin_can_view_filter_activate_deactivate_and_delete_companies_without_create_or_edit(): void
    {
        $superAdmin = $this->createSuperAdmin();

        // Manual create & edit routes are removed for Super Admin
        $this->actingAs($superAdmin)->post('/super-admin/companies', [])->assertMethodNotAllowed();

        // Company registered while Super Admin is signed in redirects back to Super Admin Dashboard
        $this->post('/register', [
            'company_name' => 'Ceylon Payroll Ltd',
            'registration_number' => 'PV-100200',
            'company_email' => 'hello@ceylon.lk',
            'company_phone' => '+94 11 555 0100',
            'company_address' => 'Colombo 02',
            'admin_name' => 'Saman Kumara',
            'admin_email' => 'saman@ceylon.lk',
            'admin_phone' => '+94 77 555 0100',
            'password' => 'CeylonPass@123',
            'password_confirmation' => 'CeylonPass@123',
        ])->assertRedirect('/super-admin/dashboard');

        $company = Company::where('name', 'Ceylon Payroll Ltd')->firstOrFail();
        $this->assertSame('ACTIVE', $company->status);

        $admin = User::where('email', 'saman@ceylon.lk')->firstOrFail();
        $this->assertSame($company->id, $admin->company_id);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);

        // Edit company routes are removed
        $this->actingAs($superAdmin)->get("/super-admin/companies/{$company->id}/edit")->assertNotFound();
        $this->actingAs($superAdmin)->put("/super-admin/companies/{$company->id}", [])->assertMethodNotAllowed();

        // Index & filter (no Register Company / Edit / Export CSV)
        $this->actingAs($superAdmin)
            ->get('/super-admin/companies?status=ACTIVE')
            ->assertOk()
            ->assertSee('Ceylon Payroll Ltd')
            ->assertDontSee('Register Company')
            ->assertDontSee('Export CSV');

        $this->actingAs($superAdmin)
            ->get('/super-admin/companies/export')
            ->assertNotFound();

        // Show detail (no Edit Company button)
        $this->actingAs($superAdmin)
            ->get("/super-admin/companies/{$company->id}")
            ->assertOk()
            ->assertSee('Ceylon Payroll Ltd')
            ->assertSee('Saman Kumara')
            ->assertDontSee('Edit Company');

        // Login succeeds immediately while company is ACTIVE
        $this->post('/login', [
            'email' => 'saman@ceylon.lk',
            'password' => 'CeylonPass@123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        // Super Admin deactivates company -> blocks Company Admin login
        $this->actingAs($superAdmin)
            ->patch("/super-admin/companies/{$company->id}/deactivate")
            ->assertRedirect();
        $this->assertSame('INACTIVE', $company->fresh()->status);

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'saman@ceylon.lk',
            'password' => 'CeylonPass@123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Super Admin reactivates company -> login succeeds again
        $this->actingAs($superAdmin)
            ->patch("/super-admin/companies/{$company->id}/activate")
            ->assertRedirect();
        $this->assertSame('ACTIVE', $company->fresh()->status);

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'saman@ceylon.lk',
            'password' => 'CeylonPass@123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        // Delete company
        $this->actingAs($superAdmin)
            ->delete("/super-admin/companies/{$company->id}")
            ->assertRedirect('/super-admin/companies');

        $this->assertDatabaseMissing('companies', ['id' => $company->id]);
        $this->assertDatabaseMissing('users', ['id' => $admin->id]);
    }

    public function test_company_admin_cannot_access_or_manage_super_admin(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $company = Company::create(['name' => 'Beta Corp', 'status' => 'ACTIVE']);
        $betaAdmin = User::create([
            'company_id' => $company->id,
            'name' => 'Beta Admin',
            'email' => 'betaadmin@beta.lk',
            'password' => Hash::make('BetaPass@123'),
            'role' => User::ROLE_ADMIN,
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($betaAdmin)->get('/users')->assertOk()->assertDontSee('Platform Super Admin');
        $this->actingAs($betaAdmin)->get("/users/{$superAdmin->id}/edit")->assertForbidden();
        $this->actingAs($betaAdmin)->delete("/users/{$superAdmin->id}")->assertForbidden();
    }

    public function test_super_admin_can_update_own_profile(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $this->actingAs($superAdmin)
            ->put('/super-admin/profile', [
                'name' => 'Chief Super Admin',
                'email' => 'superadmin@coreledger.com',
            ])
            ->assertRedirect('/super-admin/profile');

        $this->assertSame('Chief Super Admin', $superAdmin->fresh()->name);
    }

    public function test_super_admin_can_manage_company_admins_including_reset_password_status_and_force_logout(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $companyA = Company::create(['name' => 'Company Alpha', 'status' => 'ACTIVE']);
        $companyB = Company::create(['name' => 'Company Beta', 'status' => 'ACTIVE']);

        // Create Company Admin
        $this->actingAs($superAdmin)->post('/super-admin/company-admins', [
            'company_id' => $companyA->id,
            'name' => 'Alpha Chief Admin',
            'email' => 'chief@alpha.lk',
            'username' => 'alpha.chief',
            'phone' => '+94 77 111 2233',
            'status' => 'ACTIVE',
            'password' => 'AlphaPass@123',
            'password_confirmation' => 'AlphaPass@123',
        ])->assertRedirect('/super-admin/company-admins');

        $admin = User::where('email', 'chief@alpha.lk')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame($companyA->id, $admin->company_id);

        // Index & filter
        $this->actingAs($superAdmin)
            ->get('/super-admin/company-admins?company_id=' . $companyA->id)
            ->assertOk()
            ->assertSee('Alpha Chief Admin')
            ->assertDontSee('Force Logout');

        // Reassign to Company Beta
        $this->actingAs($superAdmin)->put("/super-admin/company-admins/{$admin->id}", [
            'company_id' => $companyB->id,
            'name' => 'Beta Chief Admin',
            'email' => 'chief@alpha.lk',
            'username' => 'beta.chief',
            'phone' => '+94 77 444 5566',
            'status' => 'ACTIVE',
        ])->assertRedirect('/super-admin/company-admins');

        $this->assertSame($companyB->id, $admin->fresh()->company_id);
        $this->assertSame('Beta Chief Admin', $admin->fresh()->name);

        // Reset password
        $this->actingAs($superAdmin)->patch("/super-admin/company-admins/{$admin->id}/reset-password", [
            'password' => 'NewAdmin@999',
            'password_confirmation' => 'NewAdmin@999',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('NewAdmin@999', $admin->fresh()->password));

        // Deactivate blocks login & Activate restores login
        $this->actingAs($superAdmin)->patch("/super-admin/company-admins/{$admin->id}/deactivate")->assertRedirect();
        $this->assertSame('INACTIVE', $admin->fresh()->status);

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'chief@alpha.lk',
            'password' => 'NewAdmin@999',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($superAdmin)->patch("/super-admin/company-admins/{$admin->id}/activate")->assertRedirect();
        $this->assertSame('ACTIVE', $admin->fresh()->status);

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'chief@alpha.lk',
            'password' => 'NewAdmin@999',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        // Force logout route removed
        $this->actingAs($superAdmin)->delete("/super-admin/company-admins/{$admin->id}/sessions")->assertNotFound();

        // Non-ADMIN staff user cannot be managed through company-admins routes (404)
        $staff = User::create([
            'company_id' => $companyA->id,
            'name' => 'Normal Staff',
            'email' => 'staff@alpha.lk',
            'password' => Hash::make('StaffPass@123'),
            'role' => User::ROLE_ACCOUNTANT,
            'status' => 'ACTIVE',
        ]);
        $this->actingAs($superAdmin)->get("/super-admin/company-admins/{$staff->id}/edit")->assertNotFound();

        // Super Admin can edit their own account via Company Admins, but cannot deactivate or delete themselves
        $this->actingAs($superAdmin)
            ->get("/super-admin/company-admins/{$superAdmin->id}/edit")
            ->assertOk()
            ->assertSee('Edit Super Admin');
        $this->actingAs($superAdmin)->patch("/super-admin/company-admins/{$superAdmin->id}/deactivate")->assertNotFound();
        $this->actingAs($superAdmin)->delete("/super-admin/company-admins/{$superAdmin->id}")->assertNotFound();

        // Delete Company Admin
        $this->actingAs($superAdmin)->delete("/super-admin/company-admins/{$admin->id}")
            ->assertRedirect('/super-admin/company-admins');
        $this->assertDatabaseMissing('users', ['id' => $admin->id]);
    }

    public function test_strict_email_and_password_validation_and_login_error_messages(): void
    {
        $company = Company::create(['name' => 'Val Co', 'status' => 'ACTIVE']);
        User::create([
            'company_id' => $company->id,
            'name' => 'Val User',
            'email' => 'valid@valco.lk',
            'password' => Hash::make('ValidPass@123'),
            'role' => User::ROLE_ADMIN,
            'status' => 'ACTIVE',
        ]);

        // Login form uses novalidate so clicking submit displays red inline/banner errors
        $this->get('/login')
            ->assertOk()
            ->assertSee('novalidate', false);

        // Standalone /register renders directly with novalidate and Register Company
        $this->get('/register')
            ->assertOk()
            ->assertSee('novalidate', false)
            ->assertSee('Register Company');

        $superAdmin = $this->createSuperAdmin();

        // Admin creation validates invalid email, short password, and mismatched confirmation
        $invalidAdmin = $this->actingAs($superAdmin)
            ->followingRedirects()
            ->from('/super-admin/company-admins/create')
            ->post('/super-admin/company-admins', [
                'company_id' => $company->id,
                'name' => 'Test Person',
                'email' => 'person@localhost',
                'username' => 'test.person',
                'phone' => '+94 77 123 4567',
                'password' => '123',
                'password_confirmation' => '456',
                'status' => 'ACTIVE',
            ]);

        $invalidAdmin->assertOk()
            ->assertSee('Please enter a valid email address (e.g., name@company.com).')
            ->assertSee('Password must be at least 8 characters.')
            ->assertSee('Passwords do not match.')
            ->assertSee('text-rose-500', false);

        // Typo email domains like gmai.com / gnail.com / .con / numeric TLD are blocked on admin creation
        foreach (['a@gmai.com', 'himasha@gnail.com', 'test@yahoo.con', 'abc@123.123', 'a..b@gmail.com'] as $badEmail) {
            $resp = $this->actingAs($superAdmin)
                ->from('/super-admin/company-admins/create')
                ->post('/super-admin/company-admins', [
                    'company_id' => $company->id,
                    'name' => 'Typo User',
                    'email' => $badEmail,
                    'username' => 'typo.user',
                    'phone' => '+94 77 123 4567',
                    'password' => 'StrongPass@123',
                    'password_confirmation' => 'StrongPass@123',
                    'status' => 'ACTIVE',
                ]);

            $resp->assertSessionHasErrors('email');
        }

        $typoSuggest = $this->actingAs($superAdmin)
            ->followingRedirects()
            ->from('/super-admin/company-admins/create')
            ->post('/super-admin/company-admins', [
                'company_id' => $company->id,
                'name' => 'Typo User',
                'email' => 'a@gmai.com',
                'username' => 'typo.user',
                'phone' => '+94 77 123 4567',
                'password' => 'StrongPass@123',
                'password_confirmation' => 'StrongPass@123',
                'status' => 'ACTIVE',
            ]);

        $typoSuggest->assertOk()
            ->assertSee('Did you mean gmail.com?');

        // Malformed email without TLD is rejected on login
        $this->from('/login')->post('/login', [
            'email' => 'admin@test',
            'password' => 'ValidPass@123',
        ])->assertSessionHasErrors('email');

        // Wrong password renders clear website-style error banner
        $wrongLogin = $this->followingRedirects()
            ->from('/login')
            ->post('/login', [
                'email' => 'valid@valco.lk',
                'password' => 'WrongPass@123',
            ]);

        $wrongLogin->assertOk()
            ->assertSee('Login Failed')
            ->assertSee('Invalid email or password.');

        $this->post('/register', [
            'company_name' => 'Bad Email Co',
            'registration_number' => 'PV-99999',
            'company_email' => 'bad@domain',
            'company_phone' => '+94 11 222 3333',
            'company_address' => 'Colombo',
            'admin_name' => 'Bad Admin',
            'admin_email' => 'admin@domain',
            'admin_username' => 'bad.admin',
            'admin_phone' => '+94 77 222 3333',
            'password' => 'StrongPass@123',
            'password_confirmation' => 'StrongPass@123',
        ])->assertSessionHasErrors(['company_email', 'admin_email']);
    }

    public function test_public_company_registration_with_logo_allows_super_admin_activation_adding_admin_and_deleting_logo(): void
    {
        Storage::fake('public');
        $superAdmin = $this->createSuperAdmin();

        $this->post('/register', [
            'company_name' => 'Lanka FinTech (Pvt) Ltd',
            'registration_number' => 'pv-884422',
            'company_email' => 'contact@lankafintech.lk',
            'company_phone' => '+94 11 778 8990',
            'company_address' => 'No. 100, York Street, Colombo 01',
            'logo' => UploadedFile::fake()->image('company-logo.png', 200, 200),
            'admin_name' => 'Initial Admin',
            'admin_email' => 'initial@lankafintech.lk',
            'admin_phone' => '+94 77 111 0000',
            'password' => 'InitialPass@123',
            'password_confirmation' => 'InitialPass@123',
        ])->assertRedirect('/dashboard');

        $company = Company::where('registration_number', 'PV-884422')->firstOrFail();
        $this->assertSame('ACTIVE', $company->status);
        $this->assertNull($company->website);
        $this->assertNotNull($company->logo_path);
        Storage::disk('public')->assertExists($company->logo_path);

        // Super Admin can also add another Company Admin with phone, then log in using email
        $this->actingAs($superAdmin)->post('/super-admin/company-admins', [
            'company_id' => $company->id,
            'name' => 'Ruwan Jayasinghe',
            'email' => 'ruwan@lankafintech.lk',
            'phone' => '+94 77 998 8776',
            'password' => 'RuwanPass@123',
            'password_confirmation' => 'RuwanPass@123',
            'status' => 'ACTIVE',
        ])->assertRedirect('/super-admin/company-admins');

        $admin = User::where('email', 'ruwan@lankafintech.lk')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame('+94 77 998 8776', $admin->phone);

        // Logout super admin and login as company admin using email
        $this->post('/logout');
        $this->post('/login', [
            'email' => 'ruwan@lankafintech.lk',
            'password' => 'RuwanPass@123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        // Delete company cleans up logo too
        $logoToDelete = $company->logo_path;
        $this->actingAs($superAdmin)->delete("/super-admin/companies/{$company->id}")
            ->assertRedirect('/super-admin/companies');
        Storage::disk('public')->assertMissing($logoToDelete);
    }

    public function test_system_users_tab_is_removed_and_super_admin_edit_lives_in_company_admins(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $company = Company::create([
            'name' => 'Control Corp',
            'registration_number' => 'PV-55001',
            'email' => 'info@control.lk',
            'phone' => '+94 11 444 5555',
            'address' => 'Colombo 05',
            'status' => 'ACTIVE',
        ]);

        // System Users tab and routes are removed
        $this->actingAs($superAdmin)
            ->get('/super-admin/dashboard')
            ->assertOk()
            ->assertDontSee('System Users')
            ->assertDontSee('/super-admin/users', false);

        $this->actingAs($superAdmin)->get('/super-admin/users')->assertNotFound();
        $this->actingAs($superAdmin)->get('/super-admin/permissions')->assertNotFound();

        // Company Admins page lists Super Admin with Edit Super Admin action and no username UI
        $this->actingAs($superAdmin)
            ->get('/super-admin/company-admins')
            ->assertOk()
            ->assertSee('Platform Super Admin')
            ->assertSee('Edit Super Admin')
            ->assertDontSee('No username');

        // Super Admin can update their own profile, phone, and password inside Company Admins
        $this->actingAs($superAdmin)
            ->put("/super-admin/company-admins/{$superAdmin->id}", [
                'name' => 'Updated Super Admin',
                'email' => 'superadmin@coreledger.com',
                'phone' => '+94 77 999 8888',
                'status' => 'ACTIVE',
                'password' => 'UpdatedSuper@123',
                'password_confirmation' => 'UpdatedSuper@123',
            ])
            ->assertRedirect('/super-admin/company-admins');

        $freshSuper = $superAdmin->fresh();
        $this->assertSame('Updated Super Admin', $freshSuper->name);
        $this->assertSame('+94 77 999 8888', $freshSuper->phone);
        $this->assertTrue(Hash::check('UpdatedSuper@123', $freshSuper->password));

        // Super Admin cannot deactivate themselves via Company Admins update
        $this->actingAs($superAdmin)
            ->from("/super-admin/company-admins/{$superAdmin->id}/edit")
            ->put("/super-admin/company-admins/{$superAdmin->id}", [
                'name' => 'Updated Super Admin',
                'email' => 'superadmin@coreledger.com',
                'status' => 'INACTIVE',
            ])
            ->assertSessionHasErrors('status');
        $this->assertSame('ACTIVE', $superAdmin->fresh()->status);

        // Staff roles cannot be edited or viewed in Company Admins
        $hr = User::create([
            'company_id' => $company->id,
            'name' => 'Control HR',
            'email' => 'hr@control.lk',
            'username' => 'control.hr',
            'phone' => '+94 77 200 3000',
            'role' => User::ROLE_HR,
            'status' => 'ACTIVE',
            'password' => Hash::make('HrPass@123'),
        ]);
        $this->actingAs($superAdmin)
            ->get('/super-admin/company-admins')
            ->assertOk()
            ->assertDontSee('Control HR');
        $this->actingAs($superAdmin)->get("/super-admin/company-admins/{$hr->id}/edit")->assertNotFound();
    }

    public function test_force_logout_immediately_invalidates_logged_in_session_and_redirects_to_login(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $company = Company::create(['name' => 'Session Corp', 'status' => 'ACTIVE']);
        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Session Admin',
            'email' => 'session@corp.lk',
            'username' => 'session.admin',
            'phone' => '+94 77 123 0000',
            'role' => User::ROLE_ADMIN,
            'status' => 'ACTIVE',
            'password' => Hash::make('SessionPass@123'),
        ]);

        // Admin signs in normally
        $this->post('/login', [
            'email' => 'session@corp.lk',
            'password' => 'SessionPass@123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);
        $this->get('/dashboard')
            ->assertOk()
            ->assertHeader('Cache-Control');
        $this->getJson('/session/status')
            ->assertOk()
            ->assertJson(['authenticated' => true]);

        $initialVersion = (int) $admin->fresh()->session_version;

        // Super Admin triggers Force Logout on this user (simulating another session / admin action)
        $admin->invalidateSessions();
        $this->assertSame($initialVersion + 1, (int) $admin->fresh()->session_version);

        // Open tab session check returns 401 and page requests force-logout to /login
        $this->getJson('/session/status')->assertUnauthorized();
        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }
}
