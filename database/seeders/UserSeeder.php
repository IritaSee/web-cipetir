<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'superadmin@cipetir-sukabumi.desa.id'],
            [
                'username' => 'superadmin',
                'password' => 'password',
                'is_superadmin' => true,
            ],
        );

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@cipetir-sukabumi.desa.id'],
            [
                'username' => 'admin',
                'password' => 'password',
                'is_superadmin' => false,
            ],
        );

        $permissionIds = Permission::query()
            ->whereIn('slug', ['pages', 'services', 'complaints', 'galleries'])
            ->pluck('id')
            ->all();

        $admin->permissions()->sync($permissionIds);
    }
}
