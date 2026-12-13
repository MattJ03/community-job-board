<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
class RolesAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin']);

        $permission1 = Permission::firstOrCreate(['name' => 'delete user']);
        $permission2 = Permission::firstOrCreate(['name' => 'delete listing']);
        $permission3 = Permission::firstOrCreate(['name' => 'update listing']);
        $permission4 = Permission::firstOrCreate(['name' => 'view all users']);

    }
}
