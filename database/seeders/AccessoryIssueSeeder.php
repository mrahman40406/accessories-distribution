<?php

namespace Database\Seeders;

use App\Models\AccessoryIssue;
use App\Models\Division;
use App\Models\Accessory;
use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AccessoryIssueSeeder extends Seeder
{
    public function run()
    {
        // প্রথমে ডিভিশন, এক্সেসরিজ এবং অ্যাপয়েন্টমেন্ট আইডি গুলো নিন
        $divisionIds = Division::pluck('id')->toArray();
        $accessoryIds = Accessory::pluck('id')->toArray();
        $appointmentIds = Appointment::pluck('id')->toArray();

        if (empty($divisionIds) || empty($accessoryIds)) {
            $this->command->error('Please run DivisionSeeder and AccessorySeeder first!');
            return;
        }

        $sampleData = [
            [
                'voucher_no' => '26-0036',
                'issue_date' => '2026-02-22',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)], // র্যান্ডম এক্সেসরিজ
                'division_id' => $divisionIds[array_rand($divisionIds)], // র্যান্ডম ডিভিশন
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Kaniz Fatima (2025-0150)',
                'quantity' => 1,
                'damage_quantity' => 1,
                'value' => 800,
                'remarks' => '',
                'status' => 'new'
            ],
            [
                'voucher_no' => '26-0035',
                'issue_date' => '2026-02-22',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Gp Capt Mizanur Rahman, psc ...',
                'quantity' => 1,
                'damage_quantity' => 1,
                'value' => 6000,
                'remarks' => 'Provider Maa Computer',
                'status' => 'repair'
            ],
            [
                'voucher_no' => '26-0034',
                'issue_date' => '2026-02-17',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Kaniz Fatima (2025-0150)',
                'quantity' => 1,
                'damage_quantity' => 0,
                'value' => 4000,
                'remarks' => 'Provider Vital',
                'status' => 'new'
            ],
            [
                'voucher_no' => '26-0033',
                'issue_date' => '2026-02-02',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Md Junnun Bashar Khan (2025...)',
                'quantity' => 4,
                'damage_quantity' => 3,
                'value' => 15700,
                'remarks' => 'Motherboard 110, Process...',
                'status' => 'new'
            ],
            [
                'voucher_no' => '26-0032',
                'issue_date' => '2026-02-05',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Col Kamrul Ahsan, BGBM (202...)',
                'quantity' => 1,
                'damage_quantity' => 0,
                'value' => 5500,
                'remarks' => 'Model-Deli-T016, Provide...',
                'status' => 'new'
            ],
            [
                'voucher_no' => '26-0031',
                'issue_date' => '2026-02-02',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Khondokar Lokman Hakim, AS...',
                'quantity' => 1,
                'damage_quantity' => 1,
                'value' => 3500,
                'remarks' => 'Cor i5-4GN Provider Speed',
                'status' => 'repair'
            ],
            [
                'voucher_no' => '26-0030',
                'issue_date' => '2026-02-02',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Col Abu Zafar Shaik Md Botul...',
                'quantity' => 1,
                'damage_quantity' => 1,
                'value' => 900,
                'remarks' => 'Aftech Mouse, Provider ...',
                'status' => 'new'
            ],
            [
                'voucher_no' => '26-0029',
                'issue_date' => '2026-02-02',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Md Wahidul Islam (2014-0015)',
                'quantity' => 2,
                'damage_quantity' => 1,
                'value' => 1300,
                'remarks' => 'provider Vital',
                'status' => 'new'
            ],
            [
                'voucher_no' => '26-0028',
                'issue_date' => '2026-01-15',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'MWO Md Rafiqul Islam (2025-...)',
                'quantity' => 2,
                'damage_quantity' => 1,
                'value' => 5400,
                'remarks' => 'ssd vital, ups battery vital',
                'status' => 'repair'
            ],
            [
                'voucher_no' => '26-0027',
                'issue_date' => '2026-01-27',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Brig Gen Mohammad Mustafiz...',
                'quantity' => 2,
                'damage_quantity' => 0,
                'value' => 45000,
                'remarks' => 'Laptop HP Cor i3 T36Gen ...',
                'status' => 'new'
            ],
            [
                'voucher_no' => '26-0026',
                'issue_date' => '2026-01-28',
                'accessory_id' => $accessoryIds[array_rand($accessoryIds)],
                'division_id' => $divisionIds[array_rand($divisionIds)],
                'appointment_id' => !empty($appointmentIds) ? $appointmentIds[array_rand($appointmentIds)] : null,
                'name' => 'Lt Col Jahida Parvin (2025-0065)',
                'quantity' => 1,
                'damage_quantity' => 1,
                'value' => 700,
                'remarks' => '',
                'status' => 'repair'
            ]
        ];

        foreach ($sampleData as $data) {
            AccessoryIssue::create($data);
        }

        $this->command->info('Accessory issues seeded successfully!');
    }
}