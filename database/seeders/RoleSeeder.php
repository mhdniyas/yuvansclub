<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
                'name' => 'joint secretary',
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

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
