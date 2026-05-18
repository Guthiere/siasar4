<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage-users',
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'assign-roles',
            'assign-permissions',
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',
            'view-permissions',
            'manage-surveys',
            'validate-surveys',
            'approve-surveys',
            'view-reports',
            'export-data',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Create roles and assign permissions
        $superAdminRole = Role::findOrCreate('Super Admin', 'web');
        $superAdminRole->givePermissionTo(Permission::all());

        $adminRole = Role::findOrCreate('Admin', 'web');
        $adminRole->givePermissionTo([
            'manage-users',
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'assign-roles',
            'assign-permissions',
            'view-roles',
            'edit-roles',
            'view-permissions',
            'manage-surveys',
            'validate-surveys',
            'view-reports',
            'export-data',
        ]);

        $encuestadorRole = Role::findOrCreate('encuestador', 'web');
        $encuestadorRole->givePermissionTo([
            'manage-surveys',
            'view-reports',
        ]);

        $validadorRole = Role::findOrCreate('validador', 'web');
        $validadorRole->givePermissionTo([
            'validate-surveys',
            'view-reports',
        ]);

        $supervisorRole = Role::findOrCreate('supervisor', 'web');
        $supervisorRole->givePermissionTo([
            'manage-surveys',
            'validate-surveys',
            'approve-surveys',
            'view-reports',
            'export-data',
        ]);
    }
}
