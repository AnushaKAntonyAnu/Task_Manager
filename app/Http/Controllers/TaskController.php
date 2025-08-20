<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show all tasks
    public function index()
    {
        $tasks = Task::latest()->get();
        return view('tasks', compact('tasks'));
    }

    // Store new task
    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);
        Task::create(['title' => $request->title]);
        return redirect()->back();
    }

    // Mark task completed
    public function update($id)
    {
        $task = Task::findOrFail($id);
        $task->status = 'completed';
        $task->save();
        return redirect()->back();
    }

    // Delete task
    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return redirect()->back();
    }
}
