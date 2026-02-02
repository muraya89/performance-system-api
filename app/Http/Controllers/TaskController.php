<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

    public function index() {
        $user = Auth::user();
         
        $tasks = Task::where('assigned_to', $user->id)
        ->orderBy('deadline', 'asc')
        ->get();
        return response()->json(['success' => true, 'data' => $tasks]);
    }
    
    public function employees () 
    {
        $user = Auth::user();
        if($user)
            $employees = User::where('role', 'employee')->get(['id', 'name', 'email', 'role']);
        return response()->json(['success' => true, 'data' => $employees]);
    }

    public function store(Request $request )
    {
         $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id', // must be a valid user
            'deadline' => 'required|date|after_or_equal:today',
        ]);

        // Create the task
        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'assigned_to' => $validated['assigned_to'],
            'status' => 'pending', // default status
            'created_by' => Auth::id(), // who created the task
            'deadline' => $validated['deadline'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $task
        ], 201);
    }

    public function update(Request $request, Task $task)
    {
        // Validate input (status is optional, others too)
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'status' => 'sometimes|required|in:pending,in_progress,completed',
            'deadline' => 'sometimes|required|date|after_or_equal:today',
            'assigned_to' => 'sometimes|required|exists:users,id',
        ]);

        $task->update($validated);

        return response()->json([
            'success' => true,
            'task' => $task
        ]);
    }
}