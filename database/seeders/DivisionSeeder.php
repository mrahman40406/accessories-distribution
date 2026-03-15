<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run()
    {
        $divisions = [
            ['name' => 'Finance Division', 'code' => 'FIN'],
            ['name' => 'Administration Division', 'code' => 'ADMIN'],
            ['name' => 'R&ICT Division', 'code' => 'R&ICT'],
            ['name' => 'Human Resources', 'code' => 'HR'],
            ['name' => 'Audit Division', 'code' => 'AUDIT'],
            ['name' => 'Welfare Division', 'code' => 'WELFARE'],
            ['name' => 'Secretarial Division', 'code' => 'SEC'],
            ['name' => 'Head Quarter', 'code' => 'HQ'],
        ];

        foreach ($divisions as $division) {
            Division::create($division);
        }

        $this->command->info('Divisions seeded successfully!');
    }
}