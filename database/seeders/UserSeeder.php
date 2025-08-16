<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $presidentRole = Role::where('name', 'president')->first();
        $secretaryRole = Role::where('name', 'secretary')->first();
        
        // Create president user
        $president = User::create([
            'name' => 'Jishad P',
            'email' => 'jishad@yuvans.club',
            'password' => Hash::make('password'),
        ]);
        
        // Attach president role
        $president->roles()->attach($presidentRole);
        
        // Create secretary user
        $secretary = User::create([
            'name' => 'Muhammed Niyas K M',
            'email' => 'niyas@yuvans.club',
            'password' => Hash::make('password'),
        ]);
        
        // Attach secretary role
        $secretary->roles()->attach($secretaryRole);
    }
}
