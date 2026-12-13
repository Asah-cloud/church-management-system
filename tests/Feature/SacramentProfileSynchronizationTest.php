<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\SacramentalRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SacramentProfileSynchronizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sacramental_records_keep_the_matching_profile_indicators_in_sync(): void
    {
        $member = Member::create([
            'first_name' => 'Sacrament',
            'surname' => 'Member',
            'email' => 'sacrament@example.com',
            'phone' => '0241234567',
            'password' => 'member-password',
            'membership_status' => 'member',
        ]);

        $this->actingAs($member, 'member')
            ->post(route('member.sacraments.store'), [
                'sacrament' => 'baptism',
                'date' => '2010-06-12',
                'parish' => 'Queen of Peace',
            ])
            ->assertRedirect(route('member.sacraments.index'));

        $member->refresh();
        $this->assertTrue($member->is_baptized);
        $this->assertFalse($member->is_confirmed);
        $this->assertFalse($member->first_holy_communion);

        $baptism = SacramentalRecord::query()->where('sacrament', 'baptism')->firstOrFail();

        $this->actingAs($member, 'member')
            ->put(route('member.sacraments.update', $baptism), [
                'sacrament' => 'holy_communion',
                'date' => '2017-06-12',
                'parish' => 'Queen of Peace',
            ])
            ->assertRedirect(route('member.sacraments.index'));

        $member->refresh();
        $this->assertFalse($member->is_baptized);
        $this->assertTrue($member->first_holy_communion);

        $this->actingAs($member, 'member')
            ->post(route('member.sacraments.store'), [
                'sacrament' => 'confirmation',
                'date' => '2018-06-12',
            ])
            ->assertRedirect(route('member.sacraments.index'));

        $member->refresh();
        $this->assertTrue($member->is_confirmed);

        $holyCommunion = SacramentalRecord::query()->where('sacrament', 'holy_communion')->firstOrFail();

        $this->assertSame('First Holy Communion', $holyCommunion->sacrament_label);

        $this->actingAs($member, 'member')
            ->delete(route('member.sacraments.destroy', $holyCommunion))
            ->assertRedirect(route('member.sacraments.index'));

        $member->refresh();
        $this->assertFalse($member->first_holy_communion);
        $this->assertTrue($member->is_confirmed);
    }
}
