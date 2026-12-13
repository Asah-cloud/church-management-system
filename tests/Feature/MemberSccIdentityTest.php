<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberSccIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_scc_selection_assigns_a_matching_parish_id_and_permanent_system_id(): void
    {
        $ola = $this->member('ola@example.com', '0241111111', 'ola');
        $olf = $this->member('olf@example.com', '0242222222', 'olf');
        $olqp = $this->member('olqp@example.com', '0243333333', 'olqp');

        $this->assertSame('OLA-'.now()->year.'-0001', $ola->parish_id);
        $this->assertSame('OLF-'.now()->year.'-0001', $olf->parish_id);
        $this->assertSame('OLQP-'.now()->year.'-0001', $olqp->parish_id);
        $this->assertSame('MEM-'.now()->year.'-000001', $ola->global_member_id);
        $this->assertSame('MEM-'.now()->year.'-000002', $olf->global_member_id);
        $this->assertSame('MEM-'.now()->year.'-000003', $olqp->global_member_id);

        $systemId = $ola->global_member_id;
        $ola->update(['scc' => 'olf']);

        $this->assertSame('OLF-'.now()->year.'-0002', $ola->fresh()->parish_id);
        $this->assertSame($systemId, $ola->fresh()->global_member_id);
    }

    private function member(string $email, string $phone, string $scc): Member
    {
        return Member::create([
            'first_name' => 'SCC',
            'surname' => 'Member',
            'email' => $email,
            'phone' => $phone,
            'scc' => $scc,
            'password' => 'member-password',
        ]);
    }
}
