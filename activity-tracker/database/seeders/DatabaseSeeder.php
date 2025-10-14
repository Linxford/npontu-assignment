<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ActivityType;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@npontu.com',
            'password' => Hash::make('password'),
            'phone' => '0244123456',
            'department' => 'Applications Support',
        ]);

        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@npontu.com',
            'password' => Hash::make('password'),
            'phone' => '0244123457',
            'department' => 'Applications Support',
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@npontu.com',
            'password' => Hash::make('password'),
            'phone' => '0244123458',
            'department' => 'Applications Support',
        ]);

        // Create activity types
        $activityTypes = [
            [
                'name' => 'Daily SMS Count Comparison',
                'description' => 'Compare daily SMS count with SMS count from logs',
                'is_active' => true,
            ],
            [
                'name' => 'Database Backup Verification',
                'description' => 'Verify that daily database backups completed successfully',
                'is_active' => true,
            ],
            [
                'name' => 'API Health Check',
                'description' => 'Monitor and verify all APIs are responding correctly',
                'is_active' => true,
            ],
            [
                'name' => 'Error Log Review',
                'description' => 'Review application error logs for critical issues',
                'is_active' => true,
            ],
            [
                'name' => 'Server Performance Monitoring',
                'description' => 'Check server CPU, memory, and disk usage',
                'is_active' => true,
            ],
            [
                'name' => 'Payment Gateway Status',
                'description' => 'Verify payment gateway connectivity and transactions',
                'is_active' => true,
            ],
        ];

        foreach ($activityTypes as $type) {
            ActivityType::create($type);
        }
    }
}