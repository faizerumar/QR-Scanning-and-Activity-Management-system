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

    /**
     * Retrieve children and their related activity records.
     */
    public function collection(): Collection
    {
        return Child::query()
            ->with([
                'division',
                'attendance',
                'refreshment',
                'lunch',
                'guardians',
            ])
            ->when($this->divisionId, function ($query) {
                $query->where('division_id', $this->divisionId);
            })
            ->orderBy('division_id')
            ->orderBy('child_number')
            ->get();
    }

    /**
     * Excel and CSV column headings.
     */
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

            'Total Registered Guardians',

            'Guardian Attendance',
            'Guardian Refreshments',
            'Guardian Lunch',
        ];
    }

    /**
     * Generate one summary row per child.
     */
    public function map($child): array
    {
        $divisionNumber = $child->division?->division_number ?? '';

        $divisionName = $child->division?->division_name ?? '';

        $childName = $child->child_name
            ?: 'Child ' . $child->child_number;

        /*
         * Child activity statuses.
         */
        $childAttendance = $child->attendance?->is_present
            ? 'COMPLETED'
            : 'PENDING';

        $childRefreshments = $child->refreshment?->is_given
            ? 'COMPLETED'
            : 'PENDING';

        $childLunch = $child->lunch?->is_given
            ? 'COMPLETED'
            : 'PENDING';

        /*
         * Retrieve all registered guardians.
         */
        $guardians = $child->guardians;

        $totalGuardians = $guardians->count();

        /*
         * Count completed guardian activities.
         */
        $guardianAttendanceCompleted = $guardians->filter(
            fn ($guardian) => (bool) $guardian->attendance_is_present
        )->count();

        $guardianRefreshmentsCompleted = $guardians->filter(
            fn ($guardian) => (bool) $guardian->refreshment_is_given
        )->count();

        $guardianLunchCompleted = $guardians->filter(
            fn ($guardian) => (bool) $guardian->lunch_is_given
        )->count();

        /*
         * Format guardian activity summaries.
         */
        if ($totalGuardians === 0) {
            $guardianAttendance = 'No guardians registered';
            $guardianRefreshments = 'No guardians registered';
            $guardianLunch = 'No guardians registered';
        } else {
            $guardianAttendance =
                $guardianAttendanceCompleted . ' of ' .
                $totalGuardians . ' completed';

            $guardianRefreshments =
                $guardianRefreshmentsCompleted . ' of ' .
                $totalGuardians . ' completed';

            $guardianLunch =
                $guardianLunchCompleted . ' of ' .
                $totalGuardians . ' completed';
        }

        /*
         * Return exactly one row per child.
         */
        return [
            $divisionNumber,
            $divisionName,
            $child->child_number,
            $childName,
            $child->qr_code,

            $childAttendance,
            $childRefreshments,
            $childLunch,

            $totalGuardians,

            $guardianAttendance,
            $guardianRefreshments,
            $guardianLunch,
        ];
    }
}
