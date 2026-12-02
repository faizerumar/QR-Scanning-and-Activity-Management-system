<?php

namespace App\Http\Controllers;

use App\Exports\ActivityExport;
use App\Models\Division;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;

class ActivityExportController extends Controller
{
    public function export(Request $request)
    {
        $validated = $request->validate([
            'format' => ['required', 'in:xlsx,csv'],
            'division_id' => [
                'nullable',
                'integer',
                'exists:divisions,id',
            ],
        ]);

        $divisionId = $validated['division_id'] ?? null;

        $division = $divisionId
            ? Division::findOrFail($divisionId)
            : null;

        $extension = $validated['format'];

        $filename = 'kfhi-activity-report';

        if ($division) {
            $filename .= '-division-' .
                str_pad(
                    (string) $division->division_number,
                    2,
                    '0',
                    STR_PAD_LEFT
                );
        } else {
            $filename .= '-all-divisions';
        }

        $filename .= '-' . now()->format('Ymd-His');
        $filename .= '.' . $extension;

        $writerType = $extension === 'csv'
            ? ExcelFormat::CSV
            : ExcelFormat::XLSX;

        return Excel::download(
            new ActivityExport($divisionId),
            $filename,
            $writerType
        );
    }
}
