<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Manager User
        $managerId = DB::table('users')->insertGetId([
            'username' => 'manager1',
            'phone_number' => '9876543210',
            'pin' => '1234',
            'role' => 'manager',
            'assigned_by' => 1, // Admin
            'broker_id' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Manager created: ID {$managerId}");

        // Create Broker 1 with User
        $broker1UserId = DB::table('users')->insertGetId([
            'username' => 'broker1',
            'phone_number' => '9876543211',
            'pin' => '1234',
            'role' => 'broker',
            'assigned_by' => 1, // Admin
            'broker_id' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $broker1Id = DB::table('brokers')->insertGetId([
            'registration_type' => 'individual',
            'company_name' => 'ABC Real Estate',
            'address' => '123 Main Street, Mumbai',
            'contact_number' => '9876543211',
            'account_details' => 'Account: 1234567890, IFSC: ABCD0123456',
            'gst' => '27ABCDE1234F1Z5',
            'email' => 'broker1@example.com',
            'rera_reg_no' => 'RERA/2024/001',
            'user_id' => $broker1UserId,
            'verification_status' => 'verified',
            'verified_by' => 1, // Admin
            'verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Update broker user with broker_id
        DB::table('users')->where('id', $broker1UserId)->update(['broker_id' => $broker1Id]);

        // Create Broker 1 Employee
        $broker1EmployeeId = DB::table('broker_employees')->insertGetId([
            'broker_id' => $broker1Id,
            'employee_name' => 'Rajesh Kumar',
            'employee_number' => 'EMP001',
            'employee_pin' => '1234',
            'user_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Broker 1 created: ID {$broker1Id}, User ID {$broker1UserId}");

        // Create Broker 2 with User
        $broker2UserId = DB::table('users')->insertGetId([
            'username' => 'broker2',
            'phone_number' => '9876543212',
            'pin' => '1234',
            'role' => 'broker',
            'assigned_by' => 1, // Admin
            'broker_id' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $broker2Id = DB::table('brokers')->insertGetId([
            'registration_type' => 'company',
            'company_name' => 'XYZ Properties Ltd',
            'address' => '456 Business Park, Delhi',
            'contact_number' => '9876543212',
            'account_details' => 'Account: 9876543210, IFSC: XYZD0987654',
            'gst' => '29XYZAB5678G2H6',
            'email' => 'broker2@example.com',
            'rera_reg_no' => 'RERA/2024/002',
            'user_id' => $broker2UserId,
            'verification_status' => 'verified',
            'verified_by' => 1, // Admin
            'verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Update broker user with broker_id
        DB::table('users')->where('id', $broker2UserId)->update(['broker_id' => $broker2Id]);

        // Create Broker 2 Employee
        $broker2EmployeeId = DB::table('broker_employees')->insertGetId([
            'broker_id' => $broker2Id,
            'employee_name' => 'Priya Sharma',
            'employee_number' => 'EMP002',
            'employee_pin' => '1234',
            'user_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Broker 2 created: ID {$broker2Id}, User ID {$broker2UserId}");

        // Assign Broker 1 to Manager
        DB::table('manager_broker_assignments')->insert([
            'broker_id' => $broker1Id,
            'manager_id' => $managerId,
            'assigned_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Broker 1 assigned to Manager");

        // Create 10 leads for Broker 1
        $this->createLeads($broker1Id, $broker1EmployeeId, $broker1UserId, 1, 'ABC Real Estate');
        $this->command->info("Created 10 leads for Broker 1");

        // Create 10 leads for Broker 2
        $this->createLeads($broker2Id, $broker2EmployeeId, $broker2UserId, 11, 'XYZ Properties');
        $this->command->info("Created 10 leads for Broker 2");

        $this->command->info("\n=== Dummy Data Created Successfully ===");
        $this->command->info("Manager: username=manager1, phone=9876543210, PIN=1234");
        $this->command->info("Broker 1: username=broker1, phone=9876543211, PIN=1234");
        $this->command->info("Broker 2: username=broker2, phone=9876543212, PIN=1234");
        $this->command->info("Total Leads: 20 (10 per broker)");
    }

    /**
     * Create leads for a broker
     */
    private function createLeads($brokerId, $employeeId, $userId, $startNumber, $brokerName)
    {
        $statuses = ['new', 'in-progress', 'completed', 'follow-up'];
        $cities = ['Mumbai', 'Delhi', 'Bangalore', 'Pune', 'Hyderabad'];
        $purposes = ['Residential', 'Commercial', 'Investment', 'Rental'];
        $sizes = ['1 BHK', '2 BHK', '3 BHK', '4 BHK', 'Studio'];

        for ($i = 0; $i < 10; $i++) {
            $phoneNumber = '9000000' . str_pad($startNumber + $i, 3, '0', STR_PAD_LEFT);
            
            DB::table('customers')->insert([
                'registration_type' => 'broker',
                'is_direct_visit' => false,
                'assigned_manager_id' => ($i < 5) ? DB::table('users')->where('role', 'manager')->first()->id : null,
                'direct_visit_source' => null,
                'assigned_at' => ($i < 5) ? now() : null,
                'employee_name' => ($i % 2 == 0) ? 'Rajesh Kumar' : 'Priya Sharma',
                'client_name' => 'Client ' . ($startNumber + $i),
                'client_contact_number' => $phoneNumber,
                'phone_normalized' => $phoneNumber,
                'occupation' => ['Engineer', 'Doctor', 'Businessman', 'Teacher', 'Lawyer'][$i % 5],
                'current_living_city' => $cities[$i % 5],
                'visit_date' => Carbon::now()->subDays(rand(1, 30)),
                'image_path' => null,
                'preferred_size' => $sizes[$i % 5],
                'client_budget' => rand(500000, 5000000),
                'finalize_time_period' => ['1 month', '3 months', '6 months', '1 year'][$i % 4],
                'purpose' => $purposes[$i % 4],
                'remark' => "Interested in {$sizes[$i % 5]} property in {$cities[$i % 5]}",
                'broker_id' => $brokerId,
                'employee_id' => $employeeId,
                'submitted_by' => $userId,
                'status' => $statuses[$i % 4],
                'is_duplicate' => false,
                'duplicate_of_lead_id' => null,
                'duplicate_checked_at' => null,
                'lockin_start' => null,
                'lockin_end' => null,
                'is_expired' => false,
                'created_at' => Carbon::now()->subDays(rand(1, 60)),
                'updated_at' => Carbon::now()->subDays(rand(0, 30)),
            ]);
        }
    }
}

