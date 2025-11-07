<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
        ]);

        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin');

        // Create demo users for other roles
        $sales = User::factory()->create([
            'name' => 'Sales User',
            'email' => 'sales@example.com',
            'password' => bcrypt('password'),
        ]);
        $sales->assignRole('Sales');

        $finance = User::factory()->create([
            'name' => 'Finance User',
            'email' => 'finance@example.com',
            'password' => bcrypt('password'),
        ]);
        $finance->assignRole('Finance');

        $rightsholder = User::factory()->create([
            'name' => 'Rightsholder User',
            'email' => 'rh@example.com',
            'password' => bcrypt('password'),
        ]);
        $rightsholder->assignRole('Rightsholder');
    }
}
