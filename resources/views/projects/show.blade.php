<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Project Details') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 800px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h3 class="h4 mb-0 text-dark fw-bold">{{ $project->name }}</h3>
                <span class="badge rounded-pill bg-light text-dark border p-2 px-3">
                    Status: {{ $project->status }}
                </span>
            </div>

            <div class="card-body p-4">
                <div class="mb-4">
                    <label class="text-muted small fw-bold text-uppercase mb-2 d-block">Description</label>
                    <div class="p-3 bg-light border rounded text-dark" style="white-space: pre-wrap; min-height: 100px;">
                        {{ $project->description }}
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">
                    @if(auth()->user()->admin)
                        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-success px-4">
                            Edit Project
                        </a>
                        
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger px-4" onclick="return confirm('Delete this project permanently?');">
                                Delete Project
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary px-4">
                        Back to Projects
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>