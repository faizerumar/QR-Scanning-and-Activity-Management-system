<?php

namespace App\Services;

use App\Models\Child;
use App\Models\Division;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ActivityReportPdfService
{
    public function generateAll(): array
    {
        $divisions = Division::query()
            ->orderBy('division_number')
            ->get();

        $generatedFiles = [];

        foreach ($divisions as $division) {
            $generatedFiles[] = $this->generateForDivision($division);
        }

        return $generatedFiles;
    }

    public function generateForDivision(Division $division): string
    {
        $children = Child::query()
            ->where('division_id', $division->id)
            ->with([
                'attendance',
                'refreshment',
                'lunch',
            ])
            ->orderBy('child_number')
            ->get();

        if ($children->count() !== 8) {
            throw new RuntimeException(
                "Division {$division->division_name} must have exactly 8 children. Found: {$children->count()}."
            );
        }

        $reportChildren = [];

        foreach ($children as $child) {
            $qrPath = 'qrcodes/' . $child->qr_code . '.svg';

            if (!Storage::disk('public')->exists($qrPath)) {
                throw new RuntimeException(
                    "QR image not found for {$child->qr_code}."
                );
            }

            $reportChildren[] = [
                'child_name' => $child->child_name,
                'child_number' => $child->child_number,
                'qr_code' => $child->qr_code,
                'qr_data' => base64_encode(
                    Storage::disk('public')->get($qrPath)
                ),
                'attendance' => (bool) (
                    $child->attendance?->is_present ?? false
                ),
                'refreshment' => (bool) (
                    $child->refreshment?->is_given ?? false
                ),
                'lunch' => (bool) (
                    $child->lunch?->is_given ?? false
                ),
            ];
        }

        $summary = [
            'total' => count($reportChildren),
            'attendance' => collect($reportChildren)->where('attendance', true)->count(),
            'refreshments' => collect($reportChildren)->where('refreshment', true)->count(),
            'lunches' => collect($reportChildren)->where('lunch', true)->count(),
        ];

        $pdf = Pdf::loadView('pdfs.division-activity-report', [
            'division' => $division,
            'children' => $reportChildren,
            'summary' => $summary,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $fileName = sprintf(
            'activity-report-%02d-%s.pdf',
            $division->division_number,
            Str::slug($division->division_name)
        );

        $filePath = 'activity-reports/' . $fileName;

        Storage::disk('public')->makeDirectory('activity-reports');
        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }
}
