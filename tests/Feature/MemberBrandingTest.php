<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\ParishGalleryImage;
use App\Models\ParishWebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberBrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_homepage_has_search_metadata_and_the_private_entry_points_are_not_indexable(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Our Lady Queen of Peace Catholic Church, Madina | Member Portal')
            ->assertSee('Official member portal for Our Lady Queen of Peace Catholic Church, Madina')
            ->assertSee('https://olqpmadina.org/')
            ->assertSee('application/ld+json');

        $this->get(route('member.login'))
            ->assertOk()
            ->assertSee('noindex, nofollow, noarchive');

        $this->assertStringContainsString('Sitemap: https://olqpmadina.org/sitemap.xml', (string) file_get_contents(public_path('robots.txt')));
        $this->assertStringContainsString('<loc>https://olqpmadina.org/</loc>', (string) file_get_contents(public_path('sitemap.xml')));
    }

    public function test_the_parish_logo_is_visible_on_member_entry_and_dashboard_pages(): void
    {
        $this->get(route('member.login'))
            ->assertOk()
            ->assertSee('images/logo.png');

        $this->get(route('member.register'))
            ->assertOk()
            ->assertSee('images/logo.png');

        $member = Member::create([
            'first_name' => 'Logo',
            'surname' => 'Member',
            'email' => 'logo-member@example.com',
            'phone' => '0240000000',
            'password' => 'member-password',
        ]);

        $this->actingAs($member, 'member')
            ->get(route('member.dashboard'))
            ->assertOk()
            ->assertSee('images/logo.png')
            ->assertSee('member-mobile-navigation')
            ->assertSee('>Menu<', false);
    }

    public function test_the_public_homepage_shows_its_history_and_only_configured_social_media_links(): void
    {
        ParishWebsiteSetting::current()->update([
            'facebook_url' => 'https://facebook.com/olqpmadina',
            'youtube_url' => 'https://youtube.com/@olqpmadina',
            'additional_social_links' => [
                ['platform' => 'tiktok', 'url' => 'https://tiktok.com/@olqpmadina'],
                ['platform' => 'linkedin', 'label' => 'OLQP Parish on LinkedIn', 'url' => 'https://linkedin.com/company/olqpmadina'],
            ],
            'hero_title' => 'Welcome to our parish family',
            'history_heading' => 'Our parish history, managed by staff',
            'history_content' => "Our first history paragraph.\n\nOur second history paragraph.",
            'gallery_heading' => 'Our parish gallery',
        ]);
        ParishGalleryImage::create([
            'title' => 'Sunday worship',
            'caption' => 'A celebration of faith.',
            'image_path' => 'parish-gallery/sunday-worship.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        ParishGalleryImage::create([
            'title' => 'Parish fellowship',
            'caption' => 'A shared moment of community.',
            'image_path' => 'parish-gallery/parish-fellowship.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Welcome to our parish family')
            ->assertSee('Our parish history, managed by staff')
            ->assertSee('Our first history paragraph.')
            ->assertSee('Our second history paragraph.')
            ->assertSee('Our parish gallery')
            ->assertSee('Sunday worship')
            ->assertSee('Parish fellowship')
            ->assertSee('storage/parish-gallery/sunday-worship.jpg')
            ->assertSee('storage/parish-gallery/parish-fellowship.jpg')
            ->assertDontSee('Add another parish moment')
            ->assertSee('Our Lady of Apostles Catholic Church')
            ->assertSee('Our Lady of Fatima Catholic Church')
            ->assertSee('data-reveal', false)
            ->assertSee('pulse-link', false)
            ->assertSee('https://facebook.com/olqpmadina')
            ->assertSee('https://youtube.com/@olqpmadina')
            ->assertSee('https://tiktok.com/@olqpmadina')
            ->assertSee('https://linkedin.com/company/olqpmadina')
            ->assertSee('TikTok')
            ->assertSee('OLQP Parish on LinkedIn')
            ->assertDontSee('>Instagram<', false)
            ->assertDontSee('>WhatsApp<', false);
    }
}
