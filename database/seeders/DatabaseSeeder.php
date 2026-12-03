<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Ubah role 'admin' menjadi 'super_admin'
        $adminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $kasirRole = Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
        $ownerRole = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);

        // 2. Assign role 'super_admin' ke user admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@sisiutara.com'],
            [
                'name' => 'Administrator POS',
                'password' => Hash::make('password'),
            ]
        );
        $adminUser->assignRole($adminRole); // Otomatis menjadi super admin

        $kasirUser = User::firstOrCreate(
            ['email' => 'kasir@sisiutara.com'],
            [
                'name' => 'Kasir Sisi Utara',
                'password' => Hash::make('password'),
            ]
        );
        $kasirUser->assignRole($kasirRole);

        $ownerUser = User::firstOrCreate(
            ['email' => 'owner@sisiutara.com'],
            [
                'name' => 'Owner Sisi Utara',
                'password' => Hash::make('password'),
            ]
        );
        $ownerUser->assignRole($ownerRole);

        // 3. Dummy Data Layanan Cuci Mobil & Motor
        $services = [
            [
                'name' => 'Cuci Salju Mobil Standard',
                'type' => 'mobil',
                'price' => 35000,
                'description' => 'Cuci eksterior mobil menggunakan sampo hidrolik salju & semir ban.',
            ],
            [
                'name' => 'Cuci Mobil + Wax Pengilap',
                'type' => 'mobil',
                'price' => 55000,
                'description' => 'Cuci hidrolik salju lengkap dengan lapisan wax pelindung cat.',
            ],
            [
                'name' => 'Cuci Satuan Motor Bebek/Matic',
                'type' => 'motor',
                'price' => 15000,
                'description' => 'Pencucian bodi motor matic/bebek dan pembersihan rantai/velg.',
            ],
            [
                'name' => 'Cuci Motor Sport / Big Bike',
                'type' => 'motor',
                'price' => 25000,
                'description' => 'Pencucian detail untuk motor sport 150cc ke atas dan moge.',
            ],
            [
                'name' => 'Detailing Interior Mobil Ringan',
                'type' => 'mobil',
                'price' => 80000,
                'description' => 'Vakum karpet interior, pembersihan jok, dan kesegaran kabin.',
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }

        // 4. Dummy Data Member Pelanggan
        $members = [
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'points' => 12,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'phone' => '085712345678',
                'points' => 5,
            ],
            [
                'name' => 'Ahmad Prasetyo',
                'phone' => '087899887766',
                'points' => 20,
            ],
        ];

        foreach ($members as $member) {
            Member::firstOrCreate(['phone' => $member['phone']], $member);
        }
    }
}
