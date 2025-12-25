<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user || !$user->admin) {
            abort(403, 'Only admins can access projects');
        }
        
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        if (!$user || !$user->admin) {
            abort(403, 'Only admins can access projects');
        }
        
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        
        $validated['status'] = 'Planning';

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Project created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $user = Auth::user();
        
        if (!$user || !$user->admin) {
            abort(403, 'Only admins can view projects');
        }
        
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $user = Auth::user();
        
        if (!$user || !$user->admin) {
            abort(403, 'Only admins can edit projects');
        }
        
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $user = Auth::user();
        
        if (!$user || !$user->admin) {
            abort(403, 'Only admins can update projects');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|string',
        ]);

        $project->update($validated);
        return redirect()->route('projects.index')->with('success', 'Project updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $user = Auth::user();
        
        if (!$user || !$user->admin) {
            abort(403, 'Only admins can delete projects');
        }
        
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted');
    }
}
