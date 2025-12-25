<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Task Details') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 800px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h3 class="h5 mb-0 text-primary">{{ $task->title }}</h3>
                <span class="badge bg-light text-dark border p-2">
                    Status: {{ $task->status }}
                </span>
            </div>

            <div class="card-body p-4">
                <div class="row mb-4 bg-light rounded p-3 g-3">
                    <div class="col-sm-6">
                        <p class="mb-1 text-muted small fw-bold">PROJECT</p>
                        <p class="mb-0 text-dark">{{ $task->project->name ?? 'Not assigned' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-1 text-muted small fw-bold">ASSIGNED TO</p>
                        <p class="mb-0 text-dark">
                            @if($task->users->count() > 0)
                                {{ $task->users->first()->name }}
                            @else
                                <span class="text-muted italic">Unassigned</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-5">
                    <h5 class="fw-bold small text-muted text-uppercase mb-3">Task Description</h5>
                    <p class="text-dark leading-relaxed" style="white-space: pre-wrap;">{{ $task->description }}</p>
                </div>

                <hr>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    @if(auth()->user()->admin)
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary px-4">Edit Task</a>
                        
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task permanentely?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger px-4">Delete Task</button>
                        </form>
                    @else
                        @if($task->status != 'Completed' && $task->users->contains(auth()->id()))
                            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="Completed">
                                <button type="submit" class="btn btn-success px-4">Mark as Complete</button>
                            </form>
                        @endif
                    @endif

                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary px-4">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>