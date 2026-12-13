<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Society;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocietyCategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_societies_are_split_by_category_and_members_cannot_join_from_the_wrong_section(): void
    {
        $member = Member::create([
            'first_name' => 'Akosua',
            'surname' => 'Member',
            'email' => 'akosua@example.com',
            'phone' => '0241111111',
            'password' => 'member-password',
            'membership_status' => 'member',
        ]);
        $generalSociety = Society::create([
            'name' => 'Legion of Mary',
            'category' => 'general',
        ]);
        $youthSociety = Society::create([
            'name' => 'Catholic Youth Organisation',
            'category' => 'youth',
        ]);

        $member->societies()->attach($generalSociety->id, ['is_current' => true]);

        $this->actingAs($member, 'member')
            ->get(route('member.societies.create'))
            ->assertOk()
            ->assertSee('My Societies')
            ->assertSee('Legion of Mary')
            ->assertDontSee('Catholic Youth Organisation');

        $this->actingAs($member, 'member')
            ->get(route('member.societies.create', ['type' => 'youth']))
            ->assertOk()
            ->assertSee('My Youth Societies')
            ->assertSee('Catholic Youth Organisation')
            ->assertDontSee('Legion of Mary');

        $this->actingAs($member, 'member')
            ->post(route('member.societies.store'), [
                'new_societies' => [$youthSociety->id],
            ])
            ->assertSessionHasErrors('new_societies');

        $this->actingAs($member, 'member')
            ->post(route('member.societies.store', ['type' => 'youth']), [
                'new_societies' => [$youthSociety->id],
            ])
            ->assertRedirect(route('member.societies.create', ['type' => 'youth']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('member_society', [
            'member_id' => $member->id,
            'society_id' => $youthSociety->id,
        ]);
    }
}
