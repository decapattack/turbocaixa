<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class PromoteAllUsersSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'super_admin']);
        
        $users = User::all();
        foreach ($users as $user) {
            $user->assignRole($role);
        }
    }
}
