<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            'Rideepana',
            'Kohowila',
            'Idamegama',
            'Idamepanguwa',
            'Yatilalla',
            'Kosgolla',
            'Egodawela',
            'Katekellegama',
            'Soranathota',
            'Budugekanda',
            'Legar watta',
            'Kirioruwa',
            'Pathanegedara',
            'Dikpitiya',
            'wattekale',
            'pussellawa',
            'Pussellakanda',
            'Kandegedara',
            'Ambagasdowa',
            'Moragolla',
            'Boliyadda',
            'Angoda',
            'kuttiyagolla',
            'Kithulwatta',
            'Pallekanda',
        ];

        foreach ($divisions as $index => $name) {
            Division::firstOrCreate(
                ['division_number' => $index + 1],
                ['division_name' => $name]
            );
        }
    }
}
