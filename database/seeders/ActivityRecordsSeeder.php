<?php

namespace Database\Seeders;

use App\Models\Child;
use App\Models\Attendance;
use App\Models\Refreshment;
use App\Models\Lunch;
use Illuminate\Database\Seeder;

class ActivityRecordsSeeder extends Seeder
{
    public function run(): void
    {
        $children = Child::all();

        foreach ($children as $child) {

            // Create initial attendance record
            Attendance::firstOrCreate(
                ['child_id' => $child->id],
                [
                    'is_present' => false,
                    'marked_at' => null,
                ]
            );

            // Create initial refreshment record
            Refreshment::firstOrCreate(
                ['child_id' => $child->id],
                [
                    'is_given' => false,
                    'distributed_at' => null,
                ]
            );

            // Create initial lunch record
            Lunch::firstOrCreate(
                ['child_id' => $child->id],
                [
                    'is_given' => false,
                    'distributed_at' => null,
                ]
            );
        }
    }
}
