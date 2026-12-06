<?php

namespace App\Exports;

use App\Models\Child;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ActivityExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected ?int $divisionId;

    public function __construct(?int $divisionId = null)
    {
        $this->divisionId = $divisionId;
    }

    public function collection(): Collection
    {
        return Child::query()
            ->with(['division', 'attendance', 'refreshment', 'lunch'])
            ->when($this->divisionId, function ($query) {
                $query->where('division_id', $this->divisionId);
            })
            ->orderBy('division_id')
            ->orderBy('child_number')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Division Number',
            'Division Name',
            'Child Number',
            'Child Name',
            'QR Code',
            'Child Attendance',
            'Child Refreshments',
            'Child Lunch',
            'Guardian Attendance',
            'Guardian Refreshments',
            'Guardian Lunch',
        ];
    }

    public function map($child): array
    {
        return [
            $child->division->division_number,
            $child->division->division_name,
            $child->child_number,
            $child->child_name ?: 'Child ' . $child->child_number,
            $child->qr_code,
            ($child->attendance?->is_present ?? false) ? 'COMPLETED' : 'PENDING',
            ($child->refreshment?->is_given ?? false) ? 'COMPLETED' : 'PENDING',
            ($child->lunch?->is_given ?? false) ? 'COMPLETED' : 'PENDING',
            ($child->attendance?->guardian_is_present ?? false) ? 'COMPLETED' : 'PENDING',
            ($child->refreshment?->guardian_is_given ?? false) ? 'COMPLETED' : 'PENDING',
            ($child->lunch?->guardian_is_given ?? false) ? 'COMPLETED' : 'PENDING',
        ];
    }
}
