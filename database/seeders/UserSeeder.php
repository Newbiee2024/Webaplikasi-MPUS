<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'nip' => '1234567890',
            'jabatan' => 'Admin Sistem',
            'unit_kerja' => 'IT',
            'nomor_hp' => '081234567890',
        ]);
        $admin->assignRole('admin');

        // Create teknisi user
        $teknisi = User::create([
            'name' => 'John Teknisi',
            'email' => 'teknisi@gmail.com',
            'password' => Hash::make('password'),
            'nip' => '0987654321',
            'jabatan' => 'Staff Teknis',
            'unit_kerja' => 'Teknik',
            'nomor_hp' => '081298765432',
        ]);
        $teknisi->assignRole('teknisi');

        // Create pengadaan user
        $pengadaan = User::create([
            'name' => 'Budi Pengadaan',
            'email' => 'pengadaan@gmail.com',
            'password' => Hash::make('password'),
            'nip' => '1122334455',
            'jabatan' => 'Pejabat Pengadaan',
            'unit_kerja' => 'Pengadaan',
            'nomor_hp' => '081277889900',
        ]);
        $pengadaan->assignRole('pengadaan');
    }
}