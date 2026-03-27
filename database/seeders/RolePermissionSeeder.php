<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage employees',
            'manage leave requests',
            'manage qualifications',
            'manage experiences',
            'update own profile',
            'submit leave requests',
            'manage own qualifications',
            'manage own experiences',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);

        $adminRole->syncPermissions(['manage employees', 'manage leave requests', 'manage qualifications', 'manage experiences']);
        $employeeRole->syncPermissions(['update own profile', 'submit leave requests', 'manage own qualifications', 'manage own experiences']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@ems.local'],
            ['name' => 'Admin User', 'password' => Hash::make('password123')]
        );
        $admin->assignRole('admin');
    }
}
