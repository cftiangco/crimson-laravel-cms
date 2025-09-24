<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(TypeStatusSeeder::class);
        $this->call(UserStatusSeeder::class);
        $this->call(UserRoleSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(BookingStatusSeeder::class);
        $this->call(ProcedureStatusSeeder::class);
        $this->call(DoctorStatusSeeder::class);
        $this->call(SpecializationStatusSeeder::class);
    }
}
