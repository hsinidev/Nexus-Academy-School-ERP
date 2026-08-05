<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create the 6 requested roles
        Role::firstOrCreate(['name' => 'Super Developer Admin']);
        Role::firstOrCreate(['name' => 'General School Admin']);
        Role::firstOrCreate(['name' => 'Director Admin']);
        Role::firstOrCreate(['name' => 'Teachers Admin']);
        Role::firstOrCreate(['name' => 'Parent Admin']);
        Role::firstOrCreate(['name' => 'Student Admin']);
    }
}
