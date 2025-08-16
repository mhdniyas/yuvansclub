<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates all club role types with appropriate permissions.
     * Each role has a specific description and admin status.
     */
    public function run(): void
    {
        // Define all club roles with their permissions
        $roles = [
            [
                'name' => 'president',
                'description' => 'Club president with full administrative access',
                'is_admin' => true,
            ],
            [
                'name' => 'secretary',
                'description' => 'Club secretary with administrative access',
                'is_admin' => true,
            ],
            [
                'name' => 'treasurer',
                'description' => 'Club treasurer with financial management access',
                'is_admin' => true,
            ],
            [
                'name' => 'jointsecretary',
                'description' => 'Assists the secretary in administrative duties',
                'is_admin' => true,
            ],
            [
                'name' => 'vice president',
                'description' => 'Supports the president and steps in when needed',
                'is_admin' => true,
            ],
            [
                'name' => 'executive',
                'description' => 'Executive committee member with decision-making rights',
                'is_admin' => true,
            ],
            [
                'name' => 'member',
                'description' => 'Regular club member',
                'is_admin' => false,
            ],
        ];

        $this->command->info('Creating ' . count($roles) . ' roles...');

        // Create each role
        foreach ($roles as $roleData) {
            try {
                Role::create($roleData);
                $this->command->info("Created role: {$roleData['name']}");
            } catch (\Exception $e) {
                Log::error("Failed to create role {$roleData['name']}: " . $e->getMessage());
                $this->command->error("Error creating role {$roleData['name']}: " . $e->getMessage());
            }
        }

        $this->command->info('Role seeding completed successfully!');
    }
}
