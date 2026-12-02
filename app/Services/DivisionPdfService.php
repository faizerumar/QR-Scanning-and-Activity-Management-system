<?php

namespace App\Services;

use App\Models\Child;
use App\Models\Division;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DivisionPdfService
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
            ->orderBy('child_number')
            ->get();

        if ($children->count() !== 8) {
            throw new RuntimeException(
                "Division {$division->division_name} must have exactly 8 children. Found: {$children->count()}."
            );
        }

        $cards = [];

        foreach ($children as $child) {
            $qrPath = 'qrcodes/' . $child->qr_code . '.svg';

            if (!Storage::disk('public')->exists($qrPath)) {
                throw new RuntimeException(
                    "QR image not found for {$child->qr_code}. Run php artisan qrcodes:generate first."
                );
            }

$svg = Storage::disk('public')->get($qrPath);

// Crop the SVG to the QR pattern with a 4-module quiet zone.
$svg = preg_replace(
    '/viewBox="[^"]*"/',
    'viewBox="90.56 90.56 226.41 226.41"',
    $svg,
    1
);

// Remove the large background rectangle.
$svg = preg_replace(
    '/<rect\b[^>]*\/>/',
    '',
    $svg,
    1
);
// Crop unnecessary whitespace around the QR code.
// Preserve a 4-module quiet zone for reliable scanning.
$svg = str_replace(
    'viewBox="0 0 400 400"',
    'viewBox="90.56 90.56 218.86 218.86"',
    $svg
);

// Make the SVG background pure white.
$svg = str_replace('#fefefe', '#ffffff', $svg);

            $cards[] = [
                'qr_code' => $child->qr_code,
                'child_number' => $child->child_number,
                'division_number' => $division->division_number,
                'qr_data' => base64_encode($svg),
            ];
        }

        $pdf = Pdf::loadView('pdfs.division-qrcodes', [
            'division' => $division,
            'cards' => $cards,
        ])->setPaper('a4', 'portrait');

        $fileName = sprintf(
            'division-%02d-%s.pdf',
            $division->division_number,
            Str::slug($division->division_name)
        );

        $filePath = 'division-pdfs/' . $fileName;

        Storage::disk('public')->put($filePath, $pdf->output());

        return $filePath;
    }
}