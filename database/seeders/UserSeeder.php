<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        try {
            $roles = [
                'secretary' => Role::where('name', 'secretary')->firstOrFail(),
                'treasurer' => Role::where('name', 'treasurer')->firstOrFail(),
                'vice_president' => Role::where('name', 'vice president')->firstOrFail(),
                'jointsecretary' => Role::where('name', 'jointsecretary')->firstOrFail(),
                'executive' => Role::where('name', 'executive')->firstOrFail(),
                'member' => Role::where('name', 'member')->firstOrFail(),
            ];
        } catch (\Exception $e) {
            $this->command->error('Error: Required roles not found. Please run RoleSeeder first.');
            return;
        }

        $members = [
            ['name' => 'ABHIJITH', 'role' => 'jointsecretary', 'mobile' => '9876543210', 'aadhar' => '123456789012'],
            ['name' => 'AFSAL', 'role' => 'member', 'mobile' => '9876543211', 'aadhar' => '123456789013'],
            ['name' => 'AJAY', 'role' => 'treasurer', 'mobile' => '9876543212', 'aadhar' => '123456789014'],
            ['name' => 'AJEESH', 'role' => 'executive', 'mobile' => '9876543213', 'aadhar' => '123456789015'],
            ['name' => 'AKASH', 'role' => 'executive', 'mobile' => '9876543214', 'aadhar' => '123456789016'],
            ['name' => 'AKSHAY', 'role' => 'executive', 'mobile' => '9876543215', 'aadhar' => '123456789017'],
            ['name' => 'ANANDHU', 'role' => 'member', 'mobile' => '9876543216', 'aadhar' => '123456789018'],
            ['name' => 'ASWANTH', 'role' => 'member', 'mobile' => '9876543217', 'aadhar' => '123456789019'],
            ['name' => 'GUPTA', 'role' => 'member', 'mobile' => '9876543218', 'aadhar' => '123456789020'],
            ['name' => 'JISHAD', 'role' => 'member', 'mobile' => '9876543219', 'aadhar' => '123456789021'],
            ['name' => 'JOFI', 'role' => 'member', 'mobile' => '9876543220', 'aadhar' => '123456789022'],
            ['name' => 'MANEESH', 'role' => 'member', 'mobile' => '9876543221', 'aadhar' => '123456789023'],
            ['name' => 'MANU', 'role' => 'vice_president', 'mobile' => '9876543222', 'aadhar' => '123456789024'],
            ['name' => 'MIDHUNLAL', 'role' => 'member', 'mobile' => '9876543223', 'aadhar' => '123456789025'],
            ['name' => 'NIDHINLAL', 'role' => 'member', 'mobile' => '9876543224', 'aadhar' => '123456789026'],
            ['name' => 'NIYAS', 'role' => 'secretary', 'mobile' => '9876543225', 'aadhar' => '123456789027'],
            ['name' => 'PRAJIL', 'role' => 'executive', 'mobile' => '9876543226', 'aadhar' => '123456789028'],
            ['name' => 'PRIPIN', 'role' => 'member', 'mobile' => '9876543227', 'aadhar' => '123456789029'],
            ['name' => 'RIYAS', 'role' => 'executive', 'mobile' => '9876543228', 'aadhar' => '123456789030'],
            ['name' => 'ROBIN', 'role' => 'member', 'mobile' => '9876543229', 'aadhar' => '123456789031'],
            ['name' => 'SANAL', 'role' => 'executive', 'mobile' => '9876543230', 'aadhar' => '123456789032'],
            ['name' => 'SIDHARTH', 'role' => 'member', 'mobile' => '9876543231', 'aadhar' => '123456789033'],
            ['name' => 'SOORAJ', 'role' => 'member', 'mobile' => '9876543232', 'aadhar' => '123456789034'],
            ['name' => 'SUBASH KRISHNA', 'role' => 'member', 'mobile' => '9876543233', 'aadhar' => '123456789035'],
        ];

        foreach ($members as $memberData) {
            try {
                $email = strtolower(str_replace(' ', '.', $memberData['name'])) . '@yuvans.club';
                
                $user = User::create([
                    'name' => $memberData['name'],
                    'email' => $email,
                    'password' => Hash::make('password'),
                ]);
                
                $user->roles()->attach($roles[$memberData['role']]);
                
                Member::create([
                    'user_id' => $user->id,
                    'name' => $memberData['name'],
                    'mobile' => $memberData['mobile'],
                    'aadhar' => $memberData['aadhar'],
                    'date_of_birth' => now()->subYears(rand(20, 40)),
                    'status' => 'active',
                ]);
                
                $this->command->info("Created: {$memberData['name']} ({$memberData['role']})");
            } catch (\Exception $e) {
                $this->command->error("Error creating {$memberData['name']}: " . $e->getMessage());
            }
        }
    }
}
