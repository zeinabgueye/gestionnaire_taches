<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Affiche les tâches de l'utilisateur connecté
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->latest()->get();

        $total = $tasks->count();
        $done = $tasks->where('done', true)->count();

        return view('tasks', [
            'tasks' => $tasks,
            'total' => $total,
            'done' => $done,
            'remaining' => $total - $done,
            'progress' => $total > 0 ? round($done / $total * 100) : 0,
        ]);
    }

    // Ajoute une tâche
    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:255']);
        $request->user()->tasks()->create($data);
        return back();
    }

    // Coche / décoche une tâche
    public function toggle(Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);
        $task->update(['done' => !$task->done]);
        return back();
    }

    // Supprime une tâche
    public function destroy(Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);
        $task->delete();
        return back();
    }
}
