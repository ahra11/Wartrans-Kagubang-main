<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (App::environment(['local', 'production', 'staging'])) {
            $adminRole = Role::create(['name' => 'admin']);
            $employeeRole = Role::create(['name' => 'employee']);

            $admin = User::factory()->create([
                'name' => 'admin',
                'email' => 'admin@admin.com'
            ]);

            $admin->assignRole('admin');
        }

        // if (App::environment(['local', 'staging'])) {
        //     $users = \App\Models\User::factory(20)->create();
    
        //     $users->each(function ($user) {
        //         $user->assignRole('employee');
        //     });
        // }

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
