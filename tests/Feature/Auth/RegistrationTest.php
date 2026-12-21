<?php

namespace Tests\Feature\Auth;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_and_login_pages_link_to_company_registration_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('register'), false);

        $this->get('/login')
            ->assertOk()
            ->assertSee('Register Company')
            ->assertSee(route('register'), false);

        $this->get('/register')
            ->assertOk()
            ->assertSee('Register Company')
            ->assertSee('Company Name')
            ->assertSee('Company Registration Number')
            ->assertSee('Company Email')
            ->assertSee('Company Contact Number')
            ->assertSee('Company Address')
            ->assertSee('Admin Full Name')
            ->assertSee('Admin Email')
            ->assertSee('Admin Phone Number')
            ->assertDontSee('Admin Username')
            ->assertDontSee('name="admin_username"', false)
            ->assertSee('Password')
            ->assertSee('Confirm Password')
            ->assertDontSee('Status: ACTIVE');
    }

    public function test_public_company_registration_creates_active_company_and_allows_immediate_login(): void
    {
        Storage::fake('public');

        $response = $this->post('/register', [
            'company_name' => 'Apex Holdings (Pvt) Ltd',
            'registration_number' => 'pv-123456',
            'company_email' => 'info@apex.lk',
            'company_phone' => '+94 11 234 5678',
            'company_address' => 'No. 45, Galle Road, Colombo 03',
            'logo' => UploadedFile::fake()->image('apex-logo.png', 200, 200),
            'admin_name' => 'Kasun Perera',
            'admin_email' => 'kasun@apex.lk',
            'admin_phone' => '+94 77 123 4567',
            'password' => 'AdminPass@123',
            'password_confirmation' => 'AdminPass@123',
        ]);

        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('success');

        $company = Company::where('registration_number', 'PV-123456')->firstOrFail();
        $this->assertSame('Apex Holdings (Pvt) Ltd', $company->name);
        $this->assertSame('ACTIVE', $company->status);
        $this->assertNotNull($company->logo_path);
        Storage::disk('public')->assertExists($company->logo_path);

        $admin = User::where('email', 'kasun@apex.lk')->firstOrFail();
        $this->assertSame($company->id, $admin->company_id);
        $this->assertNull($admin->username);
        $this->assertSame('+94 77 123 4567', $admin->phone);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame('ACTIVE', $admin->status);
        $this->assertAuthenticatedAs($admin);

        // Company Admin can immediately access Company Dashboard & User Management, but not Super Admin
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Apex Holdings (Pvt) Ltd')
            ->assertSee('User Management');
        $this->get('/super-admin/dashboard')->assertForbidden();
    }

    public function test_logged_in_super_admin_submitting_register_company_redirects_to_super_admin_dashboard(): void
    {
        $superAdmin = User::create([
            'company_id' => null,
            'name' => 'Super Admin',
            'email' => 'super@coreledger.com',
            'password' => Hash::make('SuperPass@123'),
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'ACTIVE',
        ]);

        $response = $this->actingAs($superAdmin)->post('/register', [
            'company_name' => 'Super Created Co',
            'registration_number' => 'PV-778899',
            'company_email' => 'info@supercreated.lk',
            'company_phone' => '+94 11 222 4444',
            'company_address' => 'Colombo 07',
            'admin_name' => 'Nimal Silva',
            'admin_email' => 'nimal@supercreated.lk',
            'admin_phone' => '+94 77 333 5555',
            'password' => 'AdminPass@123',
            'password_confirmation' => 'AdminPass@123',
        ]);

        $response->assertRedirect('/super-admin/dashboard');
        $response->assertSessionHas('success');
        $this->assertAuthenticatedAs($superAdmin);

        $company = Company::where('registration_number', 'PV-778899')->firstOrFail();
        $this->assertSame('ACTIVE', $company->status);
    }

    public function test_unassigned_user_sees_pending_company_assignment_message_on_dashboard(): void
    {
        $unassigned = User::create([
            'company_id' => null,
            'name' => 'Unassigned User',
            'email' => 'unassigned@example.com',
            'password' => Hash::make('UserPass@123'),
            'role' => User::ROLE_USER,
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($unassigned)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Pending Company Assignment')
            ->assertSee('ඔබේ ගිණුම තවම කිසිම company එකකට සම්බන්ධ කර නැත. Administrator කෙනෙකු හරහා company එකකට assign කරගන්න.')
            ->assertDontSee('Verified Staff Session');
    }
}
