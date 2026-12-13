<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Ministry;
use App\Models\MinistryServiceNote;
use App\Models\Society;
use App\Models\SocietyServiceNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ServiceRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_view_society_and_ministry_service_records(): void
    {
        $admin = User::create([
            'name' => 'Service Records Admin',
            'email' => 'service-records-admin@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));

        $member = Member::create([
            'first_name' => 'Ama',
            'surname' => 'Mensah',
            'email' => 'ama@example.com',
            'phone' => '0241111111',
            'password' => 'member-password',
        ]);
        $society = Society::create(['name' => 'Legion of Mary']);
        $ministry = Ministry::create(['name' => 'Choir']);

        SocietyServiceNote::create([
            'member_id' => $member->id,
            'society_id' => $society->id,
            'position_held' => 'Secretary',
            'date_started' => '2025-01-01',
            'achievements' => 'Organised a successful outreach.',
        ]);
        MinistryServiceNote::create([
            'member_id' => $member->id,
            'ministry_id' => $ministry->id,
            'position_held' => 'Choir Leader',
            'date_started' => '2025-02-01',
            'achievements' => 'Led the Easter music programme.',
        ]);

        $this->actingAs($admin)
            ->get('/admin/service-records')
            ->assertOk()
            ->assertSee('Society & Ministry Service Records')
            ->assertSee('Legion of Mary')
            ->assertSee('Choir')
            ->assertSee('1 January 2025')
            ->assertSee('1 February 2025')
            ->assertSee('Export CSV');

        $this->actingAs($admin);

        Livewire::test(\App\Filament\Pages\ServiceRecords::class)
            ->call('downloadCsv')
            ->assertFileDownloaded('service-records-'.now()->format('Y-m-d').'.csv');
    }
}
