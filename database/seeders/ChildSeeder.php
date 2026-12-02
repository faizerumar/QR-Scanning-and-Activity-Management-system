<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Child;
use Illuminate\Database\Seeder;

class ChildSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = Division::orderBy('division_number')->get();

        foreach ($divisions as $division) {

            for ($childNumber = 1; $childNumber <= 8; $childNumber++) {

                $qrCode = sprintf(
                    'KFHI-D%02d-C%02d',
                    $division->division_number,
                    $childNumber
                );

                Child::firstOrCreate(
                    [
                        'division_id' => $division->id,
                        'child_number' => $childNumber,
                    ],
                    [
                        'child_name' => null,
                        'qr_code' => $qrCode,
                    ]
                );
            }
        }
    }
}
