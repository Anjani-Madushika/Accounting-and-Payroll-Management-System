<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    private function createCompanyWithAdmin(): array
    {
        $company = Company::create([
            'name' => 'Apex Holdings (Pvt) Ltd',
            'registration_number' => 'PV-123456',
            'email' => 'info@apex.lk',
            'phone' => '+94 11 234 5678',
            'address' => 'No. 45, Galle Road, Colombo 03',
            'website' => 'https://apex.lk',
            'status' => 'ACTIVE',
        ]);

        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Kasun Perera',
            'email' => 'kasun@apex.lk',
            'phone' => '+94 77 123 4567',
            'password' => Hash::make('AdminPass@123'),
            'role' => User::ROLE_ADMIN,
            'status' => 'ACTIVE',
        ]);

        return [$company, $admin];
    }

    public function test_company_admin_can_view_company_settings_but_staff_and_super_admin_are_forbidden(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();

        $staff = User::create([
            'company_id' => $company->id,
            'name' => 'Nimali Accountant',
            'email' => 'nimali@apex.lk',
            'password' => Hash::make('StaffPass@123'),
            'role' => User::ROLE_ACCOUNTANT,
            'status' => 'ACTIVE',
        ]);

        $superAdmin = User::create([
            'company_id' => null,
            'name' => 'Platform Super Admin',
            'email' => 'superadmin@coreledger.com',
            'password' => Hash::make('SuperPass@123'),
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Company Settings');

        $this->actingAs($admin)
            ->get('/company/profile')
            ->assertOk()
            ->assertSee('Company Profile')
            ->assertSee('Apex Holdings (Pvt) Ltd')
            ->assertSee('PV-123456')
            ->assertSee('info@apex.lk');

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Company Settings');

        $this->actingAs($staff)->get('/company/profile')->assertForbidden();
        $this->actingAs($staff)->put('/company/profile', [])->assertForbidden();

        $this->actingAs($superAdmin)->get('/company/profile')->assertForbidden();
        $this->actingAs($superAdmin)->put('/company/profile', [])->assertForbidden();
    }

    public function test_company_admin_can_update_company_details_and_replace_or_remove_logo(): void
    {
        Storage::fake('public');

        [$company, $admin] = $this->createCompanyWithAdmin();
        $oldLogoPath = UploadedFile::fake()->image('old-logo.png', 150, 150)->store('company-logos', 'public');
        $company->update(['logo_path' => $oldLogoPath]);

        $newLogo = UploadedFile::fake()->image('new-logo.png', 200, 200);

        $response = $this->actingAs($admin)->put('/company/profile', [
            'name' => 'Apex Global Holdings (Pvt) Ltd',
            'registration_number' => 'PV-999999', // Should stay locked to PV-123456
            'email' => 'CONTACT@APEXGLOBAL.LK',
            'phone' => '+94 11 999 8888',
            'address' => 'No. 100, Union Place, Colombo 02',
            'website' => 'https://www.apexglobal.lk',
            'logo' => $newLogo,
        ]);

        $response->assertRedirect('/company/profile');
        $response->assertSessionHas('success');

        $company->refresh();
        $this->assertSame('Apex Global Holdings (Pvt) Ltd', $company->name);
        $this->assertSame('PV-123456', $company->registration_number);
        $this->assertSame('contact@apexglobal.lk', $company->email);
        $this->assertSame('+94 11 999 8888', $company->phone);
        $this->assertSame('No. 100, Union Place, Colombo 02', $company->address);
        $this->assertSame('https://www.apexglobal.lk', $company->website);
        $this->assertNotNull($company->logo_path);
        $this->assertNotSame($oldLogoPath, $company->logo_path);

        Storage::disk('public')->assertMissing($oldLogoPath);
        Storage::disk('public')->assertExists($company->logo_path);

        $uploadedPath = $company->logo_path;

        // Remove logo without uploading a new one
        $removeResponse = $this->actingAs($admin)->put('/company/profile', [
            'name' => 'Apex Global Holdings (Pvt) Ltd',
            'email' => 'contact@apexglobal.lk',
            'phone' => '+94 11 999 8888',
            'address' => 'No. 100, Union Place, Colombo 02',
            'website' => '',
            'remove_logo' => '1',
        ]);

        $removeResponse->assertRedirect('/company/profile');
        $company->refresh();
        $this->assertNull($company->logo_path);
        $this->assertNull($company->website);
        Storage::disk('public')->assertMissing($uploadedPath);
    }

    public function test_company_profile_update_validates_fields_and_checks_permission(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();

        $this->actingAs($admin)->put('/company/profile', [
            'name' => 'A',
            'email' => 'bad-email',
            'phone' => '123',
            'address' => 'No',
            'website' => 'not-a-valid-url',
        ])->assertSessionHasErrors([
            'name',
            'email',
            'phone',
            'address',
            'website',
        ]);

        // Revoke company.update permission via user_permissions override
        Permission::syncDefaultsIfEmpty();
        $permission = Permission::where('name', 'company.update')->firstOrFail();

        DB::table('user_permissions')->insert([
            'user_id' => $admin->id,
            'permission_id' => $permission->id,
            'allowed' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->get('/company/profile')->assertForbidden();
        $this->actingAs($admin)->put('/company/profile', [
            'name' => 'Updated Name',
            'email' => 'info@apex.lk',
            'phone' => '+94 11 234 5678',
            'address' => 'Colombo 03',
        ])->assertForbidden();
    }
}
