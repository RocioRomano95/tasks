<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index(){

        $tasks = Task::all();

        return Inertia::render('tasks/Index',[
            'tasks'=>$tasks
        ]);
    }

    public function store(Request $request){

        $task = Task::create([
            'title'=>$request->get('title','No title'),
            'description'=>$request->get('description','no envio nada'),
            'status'=>$request->get('status','pending'),
            'due_date'=>$request->get('due_date',null),
            'user_id'=>auth()->id(),
        ]);

        $task->save();

        return redirect()->back();
    }

    public function update(Request $request, Task $task){
        $task->update([
            'title' => $request->get('title', $task->title),
            'description' => $request->get('description', $task->description),
            'status' => $request->get('status', $task->status),
            'due_date' => $request->get('due_date', $task->due_date),
        ]);

        return redirect()->back();
    }

    public function destroy(Task $task){
        $task->delete();
        return redirect()->back();
    }
}
