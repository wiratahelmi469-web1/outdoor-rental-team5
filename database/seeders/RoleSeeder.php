<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 3 role
        $superAdmin = Role::create(['name' => 'super_admin']);
        $admin      = Role::create(['name' => 'admin']);
        $customer   = Role::create(['name' => 'customer']);

        // Buat user super_admin default
        $user = User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@rental.com',
            'password' => bcrypt('password'),
            'phone'    => '08123456789',
            'address'  => 'Jl. Admin No. 1',
        ]);

        $user->assignRole('super_admin');
    }
}
