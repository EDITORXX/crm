<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Manager User
        DB::table('users')->insert([
            'username' => 'manager',
            'phone_number' => '8888888888',
            'pin' => '1234',
            'role' => 'manager',
            'assigned_by' => 1, // Admin
            'broker_id' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create Broker User
        DB::table('users')->insert([
            'username' => 'broker',
            'phone_number' => '7777777777',
            'pin' => '1234',
            'role' => 'broker',
            'assigned_by' => 1, // Admin
            'broker_id' => null, // Will be set when broker is created
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create CRM User
        DB::table('users')->insert([
            'username' => 'crm',
            'phone_number' => '6666666666',
            'pin' => '1234',
            'role' => 'crm',
            'assigned_by' => 1, // Admin
            'broker_id' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Test users created successfully!');
        $this->command->info('Manager: username=manager, phone=8888888888, PIN=1234');
        $this->command->info('Broker: username=broker, phone=7777777777, PIN=1234');
        $this->command->info('CRM: username=crm, phone=6666666666, PIN=1234');
    }
}

