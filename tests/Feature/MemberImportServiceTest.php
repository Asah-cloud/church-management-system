<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Notifications\ImportedMemberPasswordNotification;
use App\Services\MemberImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class MemberImportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_imports_a_valid_member_spreadsheet_and_marks_records_for_review(): void
    {
        Notification::fake();

        $path = $this->spreadsheet([
            ['Import', 'Member', 'Person', 'IMPORT@EXAMPLE.COM', '024 123 4567', '', '1990-05-18', 'female', 'Ghanaian', 'single', 'Teacher', '', '', '', '2020-01-15', 'member', 'olqp'],
        ]);

        try {
            $result = app(MemberImportService::class)->import($path);
        } finally {
            @unlink($path);
        }

        $this->assertSame(1, $result['created']);
        $this->assertSame([], $result['errors']);
        $this->assertSame(1, $result['sms_queued']);
        $this->assertDatabaseHas('members', [
            'email' => 'import@example.com',
            'phone_normalized' => '+233241234567',
            'membership_status' => 'member',
            'scc' => 'olqp',
            'parish_id' => 'OLQP-'.now()->year.'-0001',
            'needs_review' => true,
            'must_change_password' => true,
        ]);
        Notification::assertSentTo(
            Member::query()->where('email', 'import@example.com')->firstOrFail(),
            ImportedMemberPasswordNotification::class,
        );
    }

    public function test_it_rejects_the_entire_file_when_any_row_is_a_duplicate(): void
    {
        Member::create([
            'first_name' => 'Existing',
            'surname' => 'Member',
            'email' => 'existing@example.com',
            'phone' => '0241111111',
            'password' => 'existing-member-password',
        ]);

        $path = $this->spreadsheet([
            ['Valid', '', 'Member', 'valid@example.com', '0242222222'],
            ['Duplicate', '', 'Member', 'duplicate@example.com', '0241111111'],
        ]);

        try {
            $result = app(MemberImportService::class)->import($path);
        } finally {
            @unlink($path);
        }

        $this->assertSame(0, $result['created']);
        $this->assertSame(0, $result['sms_queued']);
        $this->assertNotEmpty($result['errors']);
        $this->assertDatabaseMissing('members', ['email' => 'valid@example.com']);
        $this->assertDatabaseMissing('members', ['email' => 'duplicate@example.com']);
    }

    /**
     * @param  array<int, array<int, string>>  $rows
     */
    private function spreadsheet(array $rows): string
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray([
            MemberImportService::HEADERS,
            ...$rows,
        ]);

        $path = tempnam(sys_get_temp_dir(), 'member-import-').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return $path;
    }
}
