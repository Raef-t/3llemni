<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // الصلاحيات
        $permissions = [
            'manage users',
            'manage roles',
            'manage permissions',
            'manage questions',
            'manage exams',
            'manage subjects',
            'manage units',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // الأدوار
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $dataEntry = Role::firstOrCreate(['name' => 'data-entry']);
        $teacher = Role::firstOrCreate(['name' => 'teacher']);

        // ربط الصلاحيات بالأدوار
        $admin->syncPermissions($permissions); // كل الصلاحيات
        $dataEntry->syncPermissions([
            'manage questions',
            'manage exams',
            'manage subjects',
            'manage units',
        ]);
        $teacher->syncPermissions([
            'manage questions',
            'manage exams',
        ]);
    }
}
