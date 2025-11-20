<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $statusFilter = $request->get('status', 'all');

        $query = Task::with('user');

        

        if ($user->hasPermissionTo('tasks.view.all')) {

        } elseif ($user->hasPermissionTo('tasks.view.own')) {

            $query->where('user_id', $user->id);
        }

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $tasks = $query->orderBy('created_at', 'desc')->get();

        return Inertia::render('tasks/Index', [
            'user'=> $user,
            'tasks' => $tasks,
            'filters' => [
                'status' => $statusFilter,
                'userPermissions' => [
                    'canCreate' => $user->hasPermissionTo('tasks.create'),
                    'canEditAll' => $user->hasPermissionTo('tasks.edit.all'),
                    'canEditOwn' => $user->hasPermissionTo('tasks.edit.own'),
                    'canDeleteAll' => $user->hasPermissionTo('tasks.delete.all'),
                    'canDeleteOwn' => $user->hasPermissionTo('tasks.delete.own'),
                ]
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in-progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'],
            'due_date' => $validated['due_date'],
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tasks.')->with('success', 'Tarea creada exitosamente.');
    }

    public function update(Request $request, Task $task)
    {
        $user = Auth::user();

        if (!$user->hasPermissionTo('tasks.edit.all') && 
            !$user->hasPermissionTo('tasks.edit.own') && 
            $task->user_id !== $user->id) {
            abort(403, 'No tienes permisos para editar esta tarea.');
        }

        if ($user->hasPermissionTo('tasks.edit.own') && 
            !$user->hasPermissionTo('tasks.edit.all') && 
            $task->user_id !== $user->id) {
            abort(403, 'No tienes permisos para editar esta tarea.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in-progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.')->with('success', 'Tarea actualizada exitosamente.');
    }

    public function destroy(Task $task)
    {
        $user = Auth::user();

        if (!$user->hasPermissionTo('tasks.delete.all') && 
            !$user->hasPermissionTo('tasks.delete.own') && 
            $task->user_id !== $user->id) {
            abort(403, 'No tienes permisos para eliminar esta tarea.');
        }

        if ($user->hasPermissionTo('tasks.delete.own') && 
            !$user->hasPermissionTo('tasks.delete.all') && 
            $task->user_id !== $user->id) {
            abort(403, 'No tienes permisos para eliminar esta tarea.');
        }

        $task->delete();

        return redirect()->route('tasks.')->with('success', 'Tarea eliminada exitosamente.');
    }
}
