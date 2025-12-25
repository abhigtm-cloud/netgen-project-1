<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Edit Task') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 700px;">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 text-dark">
                    Edit Task: <span class="text-primary">{{ $task->title }}</span>
                </h4>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if(auth()->user()->admin)
                        <div class="mb-4">
                            <label class="form-label fw-bold">Select Project</label>
                            <select name="project_id" class="form-select" required>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $task->project_id == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Task Title</label>
                            <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Task Description</label>
                            <textarea name="description" class="form-control" rows="4" required>{{ $task->description }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Assign To Users</label>
                                @foreach($users as $user)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="user_id[]" value="{{ $user->id }}" id="user{{ $user->id }}" {{ $task->users->contains($user->id) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="user{{ $user->id }}">
                                            {{ $user->name }}
                                        </label>
                                    </div>
                                @endforeach
                          
                        </div>
                    @else
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted">Task Title</label>
                            <input type="text" class="form-control bg-light" value="{{ $task->title }}" readonly disabled>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted">Task Description</label>
                            <textarea class="form-control bg-light" rows="4" readonly disabled>{{ $task->description }}</textarea>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-bold">Task Status</label>
                        <select name="status" class="form-select border-primary" required>
                            <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2 pt-3 border-top mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            {{ auth()->user()->admin ? 'Update Task' : 'Update Status' }}
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>