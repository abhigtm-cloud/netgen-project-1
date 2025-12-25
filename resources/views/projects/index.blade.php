<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Projects') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm border">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="mb-0 h5 fw-bold">All Projects</h4>
                <a href="{{ route('projects.create') }}" class="btn btn-success">+ Create New Project</a>
            </div>

            <div class="card-body p-0">
                @if($projects->isEmpty())
                    <div class="p-5 text-center">
                        <p class="text-muted mb-0">No projects found. Create your first project!</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Project Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($projects as $project)
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark">{{ $project->name }}</td>
                                        <td class="text-muted small">
                                            {{ Str::limit($project->description, 50) }}
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-light text-dark border">
                                                {{ $project->status }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-outline-primary">View</a>
                                                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-primary">Edit</a>
                                                
                                                <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this project?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>