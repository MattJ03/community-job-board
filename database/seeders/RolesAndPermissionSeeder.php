<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission;

class RolesAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create(['name' => 'admin']);

        $permission1 = Permission::create(['name' => 'delete user']);
        $permission2 = Permission::create(['name' => 'delete listing']);
        $permission3 = Permission::create(['name' => 'update listing']);
        $permission4 = Permission::create(['name' => 'view all users']);
        
    }
}
