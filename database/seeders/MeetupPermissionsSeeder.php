<?php
// database/seeders/MeetupPermissionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class MeetupPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Meetup Permissions
        $permissions = [
            'view_meetups',
            'add_meetups',
            'edit_meetups',
            'delete_meetups',
            'restore_meetups',
            'view_locations',
            'add_locations',
            'edit_locations',
            'delete_locations',
            'restore_locations',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $superAdmin = Role::firstOrCreate(['name' => 'super admin']);
        $admin = Role::firstOrCreate(['name' => 'administrator']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $executive = Role::firstOrCreate(['name' => 'executive']);

        $superAdmin->givePermissionTo($permissions);
        $admin->givePermissionTo($permissions);
        $manager->givePermissionTo([
            'view_meetups',
            'add_meetups',
            'edit_meetups',
            'view_locations'
        ]);
        $executive->givePermissionTo([
            'view_meetups',
            'view_locations'
        ]);
    }
}
