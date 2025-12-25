<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card bg-white border shadow-sm">
            <div class="card-body p-5">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3">Welcome, {{ auth()->user()->name }}!</h1>
                    
                    @if(auth()->user()->admin)
                        @php $count = auth()->user()->unreadNotifications()->count(); @endphp
                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#notifModal">
                            Notifications ({{ $count }})
                        </button>
                    @endif
                </div>

                <hr>

                <div class="mt-4">
                    @if(auth()->user()->admin)
                        <p class="text-muted">Admin Controls:</p>
                        <a href="{{ route('projects.create') }}" class="btn btn-outline-warning me-2">Create Project</a>
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-info me-2">View Projects</a>
                        <a href="{{ route('tasks.create') }}" class="btn btn-outline-success me-2">Assign Task</a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-primary">View Tasks</a>
                    @else
                        <p class="text-muted">User Controls:</p>
                        <a href="{{ route('tasks.create') }}" class="btn btn-outline-success me-2">Create New Task</a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-primary">My Tasks</a>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="notifModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Your Notifications</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @forelse(auth()->user()->unreadNotifications as $n)
                        <div class="p-2 border-bottom">
                            <p class="mb-1">{{ $n->data['message'] }}</p>
                            @if(isset($n->data['task_id']))
                                <a href="{{ route('tasks.show', $n->data['task_id']) }}" class="btn btn-sm btn-link p-0">View Task</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-center text-muted">No new notifications</p>
                    @endforelse
                </div>
                <div class="modal-footer">
                    <a href="{{ route('admin.notifications') }}" class="btn btn-sm btn-outline-secondary">Go to Notifications Page</a>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>