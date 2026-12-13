<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MemberImportTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_download_the_member_import_template(): void
    {
        $admin = User::create([
            'name' => 'Import Admin',
            'email' => 'import-admin@example.com',
            'password' => 'secure-admin-password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));

        $this->assertTrue($admin->canAdministerPanel());

        $this->actingAs($admin)
            ->get(route('admin.members.import.template'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertDownload('member-import-template.xlsx');
    }
}
