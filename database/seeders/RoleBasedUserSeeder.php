<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\userProfiles;
use Illuminate\Support\Facades\Hash;

class RoleBasedUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@superadmin.edu.itc',
            'password' => Hash::make('@superadmin123'),
            'user_type' => 'super_admin',
            'email_verified_at' => now(),
            // 'is_active' => true,
        ]);

        userProfiles::create([
            'user_id' => $superAdmin->id,
            'first_name' => 'Super',
            'last_name' => 'Administrator',
            'address' => '123 Super Admin St, City, Country',
            'phone_number' => '+1234567890',
            'bio' => 'I am the super administrator.',
            // 'avatar' => 'images/studentlogo.png',
            'dob' => '1985-01-01',
            'gender' => 'male'
        ]);

        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.edu.itc',
            'password' => Hash::make('@admin123'),
            'user_type' => 'admin',
            'email_verified_at' => now(),
            // 'is_active' => true,
        ]);

        userProfiles::create([
            'user_id' => $admin->id,
            'first_name' => 'Admin',
            'last_name' => 'User',
            'address' => '456 Admin St, City, Country',
            'phone_number' => '+0987654321',
            'bio' => 'I am an administrator.',
            // 'avatar' => 'images/studentlogo.png',
            'dob' => '1990-01-01',
            'gender' => 'male'
        ]);

        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('@user123'),
            'user_type' => 'user',
            'email_verified_at' => now(),
            // 'is_active' => true,
        ]);

        userProfiles::create([
            'user_id' => $user->id,
            'first_name' => 'Regular',
            'last_name' => 'User',
            'address' => '789 User St, City, Country',
            'phone_number' => '+1122334455',
            'bio' => 'I am a regular user.',
            // 'avatar' => 'images/studentlogo.png',
            'dob' => '1995-05-15',
            'gender' => 'female'
        ]);

        // Create Sample Students
        for ($i = 1; $i <= 10; $i++) {
            $student = User::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@exam.com",
                'password' => Hash::make('password123'),
                'user_type' => "user",
                'email_verified_at' => now(),
                'is_active' => true,
            ]);

            userProfiles::create([
                'user_id' => $student->id,
                'first_name' => "Student",
                'last_name' => "{$i}",
                'date_of_birth' => '2000-01-01',
                'gender' => $i % 2 == 0 ? 'female' : 'male',
            ]);
        }
    }
}