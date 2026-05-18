<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        // Create test user with Super Admin role
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@siasar4.test',
            'password' => Hash::make('123'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('Super Admin');

        // Create additional test users
        User::factory(30)->create();
    }
}
