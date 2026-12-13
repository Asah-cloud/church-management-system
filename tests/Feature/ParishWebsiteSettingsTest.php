<?php

namespace Tests\Feature;

use App\Models\ParishWebsiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ParishWebsiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_open_the_parish_website_settings_page(): void
    {
        $admin = User::create([
            'name' => 'Website Admin',
            'email' => 'website-admin@example.com',
            'password' => 'secure-admin-password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));

        $settings = ParishWebsiteSetting::current();

        $this->actingAs($admin)
            ->get('/admin/parish-website-settings')
            ->assertOk()
            ->assertSee('Parish Website Settings')
            ->assertSee('Facebook');

        $this->actingAs($admin)
            ->get("/admin/parish-website-settings/{$settings->id}/edit")
            ->assertOk()
            ->assertSee('Landing page hero')
            ->assertSee('Parish history')
            ->assertSee('Social media links')
            ->assertSee('Additional social media links')
            ->assertSee('TikTok')
            ->assertSee('LinkedIn');

        $this->actingAs($admin)
            ->get('/admin/parish-gallery-images')
            ->assertOk()
            ->assertSee('Upload Parish Photo');

        $this->actingAs($admin)
            ->get('/admin/parish-gallery-images/create')
            ->assertOk()
            ->assertSee('Parish Gallery Images')
            ->assertSee('Gallery image');

        $this->assertDatabaseHas('parish_website_settings', ['id' => $settings->id]);
    }
}
