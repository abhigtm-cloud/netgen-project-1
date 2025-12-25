<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Notifications</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($notifications->isEmpty())
                        <p>No notifications.</p>
                    @else
                        <ul>
                            @foreach($notifications as $n)
                                <li class="p-2 border-b">
                                    {{ $n->data['message'] ?? 'Notification' }}
                                    @if(isset($n->data['task_id']))
                                        <a href="{{ route('tasks.show', $n->data['task_id']) }}">View</a>
                                    @endif
                                    @if(is_null($n->read_at))
                                        <form action="{{ route('notifications.read', $n->id) }}" method="POST" style="display:inline">@csrf
                                            <button type="submit" style="margin-left:8px">Mark read</button>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>