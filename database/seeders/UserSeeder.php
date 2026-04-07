<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Dinas Perhubungan',
            'email' => 'admin@dishub.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Operator
        User::create([
            'name' => 'Petugas Operator Uji KIR',
            'email' => 'operator@dishub.go.id',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        // 3. Akun User / Pemilik Kendaraan
        User::create([
            'name' => 'Andi Setiawan',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);


        $this->command->info('✅ User Seeder berhasil dijalankan!');
        $this->command->info('📋 Akun default:');
        $this->command->info('   Admin    : admin@dishub.go.id / password');
        $this->command->info('   Operator : operator@dishub.go.id / password');
        $this->command->info('   User     : andi@example.com / password');
    }
}