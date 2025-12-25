<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tasks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="font-size: 18px;">All Tasks</h3>
                        <a href="{{ route('tasks.create') }}" style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">+ Create New Task</a>
                    </div>

                    @if($tasks->isEmpty())
                        <p style="padding: 20px; background-color: #e9ecef; border-radius: 4px;">No tasks found. Create your first task!</p>
                    @else
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th style="background-color: #f9f9f9; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; font-weight: bold;">Task Title</th>
                                    <th style="background-color: #f9f9f9; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; font-weight: bold;">Project Name</th>
                                    <th style="background-color: #f9f9f9; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; font-weight: bold;">Status</th>
                                    <th style="background-color: #f9f9f9; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; font-weight: bold;">Assigned To</th>
                                    <th style="background-color: #f9f9f9; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; font-weight: bold;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tasks as $task)
                                <tr style="border-bottom: 1px solid #ddd;">
                                    <td style="padding: 12px;">{{ $task->title }}</td>
                                    <td style="padding: 12px;">{{ $task->project->name ?? 'N/A' }}</td>
                                    <td style="padding: 12px;">
                                        <span style="padding: 4px 8px; border-radius: 4px; background-color: #e9ecef;">
                                            {{ $task->status }}
                                        </span>
                                    </td>
                                    <td style="padding: 12px;">
                                        @if($task->users->count() > 0)
                                            @foreach($task->users as $assignedUser)
                                                <span style="background-color: #d1ecf1; padding: 4px 8px; border-radius: 4px; display: inline-block; margin-right: 5px;">{{ $assignedUser->name }}</span>
                                            @endforeach
                                        @else
                                            <span style="color: #999;">Unassigned</span>
                                        @endif
                                    </td>
                                    <td style="padding: 12px;">
                                        @if(auth()->user()->admin)
                                            <a href="{{ route('tasks.edit', $task->id) }}" style="background-color: #007bff; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; display: inline-block; margin-right: 5px;">Edit</a>
                                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="padding: 6px 12px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;" onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
                                            </form>
                                        @else
                                            @if($task->status != 'Completed' && $task->users->contains(auth()->id()))
                                                <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="Completed">
                                                    <button type="submit" style="padding: 6px 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">Mark as Complete</button>
                                                </form>
                                            @else
                                                <span style="color: #6c757d;">{{ $task->status == 'Completed' ? 'Completed' : 'Unavailable' }}</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
