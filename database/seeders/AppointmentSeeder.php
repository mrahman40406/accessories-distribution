<?php

namespace Database\Seeders;

use App\Models\Appointment;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        $appointments = [
            ['name' => 'Director General', 'rank' => 'Brig Gen'],
            ['name' => 'Deputy Director General', 'rank' => 'Col'],
            ['name' => 'General Manager', 'rank' => 'Lt Col'],
            ['name' => 'Deputy General Manager', 'rank' => 'Maj'],
            ['name' => 'Manager Grade-I', 'rank' => 'Capt'],
            ['name' => 'Manager Grade-II', 'rank' => 'Lt'],
            ['name' => 'Accounts Officer', 'rank' => 'Officer'],
            ['name' => 'Deputy Accounts Officer', 'rank' => 'Officer'],
            ['name' => 'High Skilled Assistant', 'rank' => 'Staff'],
            ['name' => 'Office Assistant', 'rank' => 'Staff'],
            ['name' => 'Junior Assistant Engineer', 'rank' => 'Engineer'],
            ['name' => 'Assistant Engineer', 'rank' => 'Engineer'],
            ['name' => 'System Analyst', 'rank' => 'Officer'],
            ['name' => 'Programmer', 'rank' => 'Officer'],
            ['name' => 'Network Administrator', 'rank' => 'Officer'],
        ];

        foreach ($appointments as $appointment) {
            Appointment::create($appointment);
        }

        $this->command->info('Appointments seeded successfully!');
    }
}