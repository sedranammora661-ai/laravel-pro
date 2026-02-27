<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $user = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web',
        ]);

        $admin = User::firstOrCreate([
            'name' => 'samar',
            'email' => 'samarsalha@gmail.com',
            'image' => '1770486218.jpg',
            'password' => Hash::make('admin'),
            'is_admin' => true,
            'is_locked' => true
        ]);
        $admin->assignRole("admin");


    }
}
