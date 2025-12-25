<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskCompleteNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        if ($user->admin) {
            $tasks = Task::all();
        } else {
            $tasks = $user->tasks;
        }
        
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $projects = Project::all();
        $users = User::where('admin', false)->get();
        
        return view('tasks.create', compact('projects', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'You must be logged in');
        }
        
        if ($user->admin) {
            $validated = $request->validate([
                'project_id' => 'required',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'user_id' => 'required|array',
                'user_id.*' => 'exists:users,id',
            ]);
            $userIds = $validated['user_id'];
            unset($validated['user_id']);
        } else {
            $validated = $request->validate([
                'project_id' => 'required',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
            ]);
            $userIds = [$user->id];
        }

        $validated['status'] = 'Pending';
        $task = Task::create($validated);
        $task->users()->attach($userIds);
        
        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'You must be logged in');
        }
        
        if (!$user->admin && !$task->users->contains($user->id)) {
            abort(403, 'You can only view your own tasks');
        }
        
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'You must be logged in');
        }
        
        if (!$user->admin && !$task->users->contains($user->id)) {
            abort(403, 'You can only edit your own tasks');
        }
        
        $projects = Project::all();
        $users = User::where('admin', false)->get();
        
        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'You must be logged in');
        }
        
        if ($user->admin) {
            $validated = $request->validate([
                'project_id' => 'required',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'status' => 'required|string',
                'user_id' => 'required|array',
                'user_id.*' => 'exists:users,id',
            ]);
            
            $userIds = $validated['user_id'];
            unset($validated['user_id']);
            $task->update($validated);
            $task->users()->sync($userIds);
        } else {
            if (!$task->users->contains($user->id)) {
                abort(403, 'You can only update your own tasks');
            }
            
            $validated = $request->validate([
                'status' => 'required|string',
            ]);

            $attrs = ['status' => $validated['status']];
            if (strtolower($validated['status']) === 'completed') {
                $attrs['completed_at'] = now();
            }
            $task->update($attrs);

            $admins = User::where('admin', true)->get();
            Notification::send($admins, new TaskCompleteNotification($task, $user));
            
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(403, 'You must be logged in');
        }
        
        if (!$user->admin && !$task->users->contains($user->id)) {
            abort(403, 'You can only delete your own tasks');
        }
        
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }
}
