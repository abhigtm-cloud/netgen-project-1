<div>
    <div class="flex justify-between align-top py-4">
        <x-ui.input
            wire:model.live="detailTasksSearch"
            type="text"
            placeholder="Search {{ __('crud.tasks.collectionTitle') }}..."
        />

        @can('create', App\Models\Task::class)
        <a wire:click="newTask()">
            <x-ui.button>New</x-ui.button>
        </a>
        @endcan
    </div>

    {{-- Modal --}}
    <x-ui.modal wire:model="showingModal">
        <div class="overflow-hidden border rounded-lg bg-white">
            <form class="w-full mb-0" wire:submit.prevent="save">
                <div class="p-6 space-y-3">
                    <div class="w-full">
                        <x-ui.label for="title"
                            >{{ __('crud.tasks.inputs.title.label')
                            }}</x-ui.label
                        >
                        <x-ui.input.text
                            class="w-full"
                            wire:model="form.title"
                            name="title"
                            id="title"
                            placeholder="{{ __('crud.tasks.inputs.title.placeholder') }}"
                        />
                        <x-ui.input.error for="form.title" />
                    </div>

                    <div class="w-full">
                        <x-ui.label for="description"
                            >{{ __('crud.tasks.inputs.description.label')
                            }}</x-ui.label
                        >
                        <x-ui.input.textarea
                            class="w-full"
                            wire:model="form.description"
                            rows="6"
                            name="description"
                            id="description"
                            placeholder="{{ __('crud.tasks.inputs.description.placeholder') }}"
                        />
                        <x-ui.input.error for="form.description" />
                    </div>

                    <div class="w-full">
                        <x-ui.label for="status"
                            >{{ __('crud.tasks.inputs.status.label')
                            }}</x-ui.label
                        >
                        <x-ui.input.text
                            class="w-full"
                            wire:model="form.status"
                            name="status"
                            id="status"
                            placeholder="{{ __('crud.tasks.inputs.status.placeholder') }}"
                        />
                        <x-ui.input.error for="form.status" />
                    </div>

                    <div class="w-full">
                        <x-ui.label for="deleted_at"
                            >{{ __('crud.tasks.inputs.deleted_at.label')
                            }}</x-ui.label
                        >
                        <x-ui.input.date-time
                            class="w-full"
                            wire:model="form.deleted_at"
                            name="deleted_at"
                            id="deleted_at"
                        />
                        <x-ui.input.error for="form.deleted_at" />
                    </div>
                </div>

                <div
                    class="flex justify-between mt-4 border-t border-gray-50 bg-gray-50 p-4"
                >
                    <div>
                        <!-- Other buttons here -->
                    </div>
                    <div>
                        <x-ui.button type="submit">Save</x-ui.button>
                    </div>
                </div>
            </form>
        </div>
    </x-ui.modal>

    {{-- Delete Modal --}}
    <x-ui.modal.confirm wire:model="confirmingTaskDeletion">
        <x-slot name="title"> {{ __('Delete') }} </x-slot>

        <x-slot name="content"> {{ __('Are you sure?') }} </x-slot>

        <x-slot name="footer">
            <x-ui.button
                wire:click="$toggle('confirmingTaskDeletion')"
                wire:loading.attr="disabled"
            >
                {{ __('Cancel') }}
            </x-ui.button>

            <x-ui.button.danger
                class="ml-3"
                wire:click="deleteTask({{ $deletingTask }})"
                wire:loading.attr="disabled"
            >
                {{ __('Delete') }}
            </x-ui.button.danger>
        </x-slot>
    </x-ui.modal.confirm>

    {{-- Index Table --}}
    <x-ui.container.table>
        <x-ui.table>
            <x-slot name="head">
                <x-ui.table.header for-detailCrud wire:click="sortBy('title')"
                    >{{ __('crud.tasks.inputs.title.label')
                    }}</x-ui.table.header
                >
                <x-ui.table.header
                    for-detailCrud
                    wire:click="sortBy('description')"
                    >{{ __('crud.tasks.inputs.description.label')
                    }}</x-ui.table.header
                >
                <x-ui.table.header for-detailCrud wire:click="sortBy('status')"
                    >{{ __('crud.tasks.inputs.status.label')
                    }}</x-ui.table.header
                >
                <x-ui.table.header
                    for-detailCrud
                    wire:click="sortBy('deleted_at')"
                    >{{ __('crud.tasks.inputs.deleted_at.label')
                    }}</x-ui.table.header
                >
                <x-ui.table.action-header>Actions</x-ui.table.action-header>
            </x-slot>

            <x-slot name="body">
                @forelse ($detailTasks as $task)
                <x-ui.table.row wire:loading.class.delay="opacity-75">
                    <x-ui.table.column for-detailCrud
                        >{{ $task->title }}</x-ui.table.column
                    >
                    <x-ui.table.column for-detailCrud
                        >{{ $task->description }}</x-ui.table.column
                    >
                    <x-ui.table.column for-detailCrud
                        >{{ $task->status }}</x-ui.table.column
                    >
                    <x-ui.table.column for-detailCrud
                        >{{ $task->deleted_at }}</x-ui.table.column
                    >
                    <x-ui.table.action-column>
                        @can('update', $task)
                        <x-ui.action wire:click="editTask({{ $task->id }})"
                            >Edit</x-ui.action
                        >
                        @endcan @can('delete', $task)
                        <x-ui.action.danger
                            wire:click="confirmTaskDeletion({{ $task->id }})"
                            >Delete</x-ui.action.danger
                        >
                        @endcan
                    </x-ui.table.action-column>
                </x-ui.table.row>
                @empty
                <x-ui.table.row>
                    <x-ui.table.column colspan="5"
                        >No {{ __('crud.tasks.collectionTitle') }} found.</x-ui.table.column
                    >
                </x-ui.table.row>
                @endforelse
            </x-slot>
        </x-ui.table>

        <div class="mt-2">{{ $detailTasks->links() }}</div>
    </x-ui.container.table>
</div>
