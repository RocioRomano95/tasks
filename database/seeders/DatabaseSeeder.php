<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        // Crear usuario Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole('admin');

        // Crear usuario Editor
        $editor = User::firstOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name' => 'Editor User',
                'password' => bcrypt('password'),
            ]
        );
        $editor->assignRole('editor');

        // Crear usuario Editor (rol por defecto para nuevos usuarios)
        $editor = User::firstOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name' => 'Editor User',
                'password' => bcrypt('password'),
            ]
        );
        $editor->assignRole('editor');

        // Crear usuario Viewer (rol de solo lectura)
        $viewer = User::firstOrCreate(
            ['email' => 'viewer@example.com'],
            [
                'name' => 'Viewer User',
                'password' => bcrypt('password'),
            ]
        );
        $viewer->assignRole('viewer');

        // Eliminar tareas existentes para evitar duplicados
        Task::query()->delete();

        // Crear tareas para el Admin
        Task::create([
            'title' => 'Revisión del sistema',
            'description' => 'Revisar el sistema de permisos y roles',
            'status' => 'completed',
            'due_date' => '2025-11-25',
            'user_id' => $admin->id,
        ]);

        Task::create([
            'title' => 'Configuración inicial',
            'description' => 'Realizar la configuración inicial del servidor',
            'status' => 'in-progress',
            'due_date' => '2025-11-23',
            'user_id' => $admin->id,
        ]);

        // Crear tareas para el Editor
        Task::create([
            'title' => 'Actualizar documentación',
            'description' => 'Actualizar la documentación del proyecto',
            'status' => 'pending',
            'due_date' => '2025-11-27',
            'user_id' => $editor->id,
        ]);

        Task::create([
            'title' => 'Corregir bugs',
            'description' => 'Corregir los bugs reportados en el sistema',
            'status' => 'in-progress',
            'due_date' => '2025-11-22',
            'user_id' => $editor->id,
        ]);

        Task::create([
            'title' => 'Optimizar consultas',
            'description' => 'Optimizar las consultas de la base de datos',
            'status' => 'completed',
            'due_date' => '2025-11-19',
            'user_id' => $editor->id,
        ]);

        // Crear tareas para el Viewer
        Task::create([
            'title' => 'Revisión de documentación',
            'description' => 'Revisar la documentación actual del sistema',
            'status' => 'pending',
            'due_date' => '2025-11-30',
            'user_id' => $viewer->id,
        ]);

        Task::create([
            'title' => 'Análisis de requerimientos',
            'description' => 'Analizar los nuevos requerimientos del cliente',
            'status' => 'in-progress',
            'due_date' => '2025-11-25',
            'user_id' => $viewer->id,
        ]);

        Task::create([
            'title' => 'Reporte semanal',
            'description' => 'Generar el reporte semanal de actividades',
            'status' => 'completed',
            'due_date' => '2025-11-18',
            'user_id' => $viewer->id,
        ]);
    }
}
