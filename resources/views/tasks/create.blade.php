<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Create Task') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 700px;">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0">
                    {{ auth()->user()->admin ? 'Assign Task to User' : 'Create New Task' }}
                </h4>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold">Select Project</label>
                        <select name="project_id" class="form-select form-select-lg" required>
                            <option value="">-- Choose a Project --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Task Title</label>
                        <input type="text" name="title" class="form-control" placeholder="What needs to be done?" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Enter task details..." required></textarea>
                    </div>

                    @if(auth()->user()->admin)
                        <div class="mb-4">
                            <label class="form-label fw-bold">Assign to Users</label>
                                @foreach($users as $user)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="user_id[]" value="{{ $user->id }}" id="user{{ $user->id }}">
                                        <label class="form-check-label" for="user{{ $user->id }}">
                                            {{ $user->name }}
                                        </label>
                                    </div>
                                @endforeach
                        
                        </div>
                    @endif

                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4">Create Task</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-light border px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>