<?php

namespace Tests\Feature;

use App\Models\Devotion;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberDevotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_open_a_published_devotion_in_its_full_view(): void
    {
        $member = $this->member();
        $devotion = Devotion::create([
            'title' => 'Walking in hope',
            'description' => "Take a moment to pray.\nGod is with you today.",
            'devotion_date' => now(),
            'is_published' => true,
        ]);

        $this->actingAs($member, 'member')
            ->get(route('member.devotions.show', $devotion))
            ->assertOk()
            ->assertSee('Walking in hope')
            ->assertSee('God is with you today.')
            ->assertSee('Back to dashboard')
            ->assertSee('Asah Apex')
            ->assertSee('Where elite software architecture meets luxury design.');
    }

    public function test_a_member_cannot_open_an_unpublished_devotion(): void
    {
        $member = $this->member();
        $devotion = Devotion::create([
            'title' => 'Private devotion',
            'description' => 'Not yet ready.',
            'devotion_date' => now(),
            'is_published' => false,
        ]);

        $this->actingAs($member, 'member')
            ->get(route('member.devotions.show', $devotion))
            ->assertNotFound();
    }

    private function member(): Member
    {
        return Member::create([
            'first_name' => 'Devotion',
            'surname' => 'Member',
            'email' => 'devotion-member@example.com',
            'phone' => '0240000000',
            'password' => 'member-password',
        ]);
    }
}
