<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MemberImportService;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MemberImportController extends Controller
{
    public function template(Request $request)
    {
        abort_unless($request->user()?->canAdministerPanel(), 403);

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Members');
        $sheet->fromArray(MemberImportService::HEADERS, null, 'A1');
        $sheet->fromArray([[
            'Ama', 'Serwaa', 'Mensah', 'ama@example.com', '024 123 4567', '',
            '1990-05-18', 'female', 'Ghanaian', 'married', 'Teacher', 'Education',
            'Madina, Accra', 'GA-123-4567', '2020-01-15', 'member', 'olqp',
            'Main Church', '', 'yes', 'yes', 'yes', 'married_in_church', '2015-08-22',
            'Kofi Mensah', 'Akosua Mensah', 'Kwame Mensah', '2', 'Kojo Mensah, Abena Mensah',
            'Kwame Mensah', 'Spouse', '024 765 4321', 'Imported from parish register',
        ]], null, 'A2');
        $sheet->freezePane('A2');
        $sheet->getStyle('A1:AG1')->getFont()->setBold(true);

        foreach (range(1, count(MemberImportService::HEADERS)) as $index) {
            $column = Coordinate::stringFromColumnIndex($index);
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'member-import-template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
