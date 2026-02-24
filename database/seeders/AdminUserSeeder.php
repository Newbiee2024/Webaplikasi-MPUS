<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Cek apakah admin sudah ada
        $adminExists = User::where('email', 'admin@mpus.com')
                          ->orWhere('username', 'admin')
                          ->exists();
        
        if (!$adminExists) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@mpus.com',
                'username' => 'admin',
                'nip' => '1234567890',
                'password' => Hash::make('password123'),
                'jabatan' => 'Administrator',
                'unit_kerja' => 'IT Department',
                'nomor_hp' => '081234567890',
                'role' => 'admin',
                'download_status' => true,
            ]);
            
            $this->command->info('Admin user created successfully!');
        } else {
            $this->command->info('Admin user already exists!');
        }

        // Cek apakah user contoh sudah ada
        $userExists = User::where('email', 'user@mpus.com')
                         ->orWhere('username', 'johndoe')
                         ->exists();
        
        if (!$userExists) {
            User::create([
                'name' => 'John Doe',
                'email' => 'user@mpus.com',
                'username' => 'johndoe',
                'nip' => '0987654321',
                'password' => Hash::make('password123'),
                'jabatan' => 'Staff',
                'unit_kerja' => 'Finance Department',
                'nomor_hp' => '081298765432',
                'role' => 'user',
                'download_status' => false,
            ]);
            
            $this->command->info('Example user created successfully!');
        } else {
            $this->command->info('Example user already exists!');
        }
    }
}