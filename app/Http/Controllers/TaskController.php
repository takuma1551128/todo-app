<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('status', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
        ], [
            'name.required' => 'タスク名を入力してください。',
            'name.max' => 'タスク名は100文字以内で入力してください。',
        ]);

        Task::create([
            'name' => $request->input('name'),
            'status' => false,
        ]);

        return redirect()->route('tasks.index');
    }

    public function complete($id)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'status' => true,
        ]);

        return redirect()->route('tasks.index');
    }

    public function undo($id)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'status' => false,
        ]);

        return redirect()->route('tasks.index');
    }
}