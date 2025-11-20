<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos
        $permissions = [
            'tasks.view.all',
            'tasks.view.own',
            'tasks.create',
            'tasks.edit.all',
            'tasks.edit.own',
            'tasks.delete.all',
            'tasks.delete.own',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $viewerRole = Role::firstOrCreate(['name' => 'viewer']);

        $adminRole->givePermissionTo([
            'tasks.view.all',
            'tasks.create',
            'tasks.edit.all',
            'tasks.delete.all',
        ]);

        $editorRole->givePermissionTo([
            'tasks.view.own',
            'tasks.create',
            'tasks.edit.own',
            'tasks.delete.own',
        ]);

        $viewerRole->givePermissionTo([
            'tasks.view.own',
        ]);

        $this->command->info('Roles y permisos creados exitosamente.');
    }
}
