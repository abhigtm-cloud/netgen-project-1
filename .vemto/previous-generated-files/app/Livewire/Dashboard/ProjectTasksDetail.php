<?php

namespace App\Livewire\Dashboard;

use Livewire\Form;
use App\Models\Task;
use Livewire\Component;
use App\Models\project;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use App\Livewire\Dashboard\Tasks\Forms\CreateDetailForm;
use App\Livewire\Dashboard\Tasks\Forms\UpdateDetailForm;

class ProjectTasksDetail extends Component
{
    use WithFileUploads, WithPagination;

    public CreateDetailForm|UpdateDetailForm $form;

    public ?Task $task;
    public project $project;

    public $showingModal = false;

    public $detailTasksSearch = '';
    public $detailTasksSortField = 'updated_at';
    public $detailTasksSortDirection = 'desc';

    public $queryString = [
        'detailTasksSearch',
        'detailTasksSortField',
        'detailTasksSortDirection',
    ];

    public $confirmingTaskDeletion = false;
    public string $deletingTask;

    public function mount()
    {
        $this->form = new CreateDetailForm($this, 'form');
    }

    public function newTask()
    {
        $this->form = new CreateDetailForm($this, 'form');
        $this->task = null;

        $this->showModal();
    }

    public function editTask(Task $task)
    {
        $this->form = new UpdateDetailForm($this, 'form');
        $this->form->setTask($task);
        $this->task = $task;

        $this->showModal();
    }

    public function showModal()
    {
        $this->showingModal = true;
    }

    public function closeModal()
    {
        $this->showingModal = false;
    }

    public function confirmTaskDeletion(string $id)
    {
        $this->deletingTask = $id;

        $this->confirmingTaskDeletion = true;
    }

    public function deleteTask(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        $this->confirmingTaskDeletion = false;
    }

    public function save()
    {
        if (empty($this->task)) {
            $this->authorize('create', Task::class);
        } else {
            $this->authorize('update', $this->task);
        }

        $this->form->project_id = $this->project->id;
        $this->form->save();

        $this->closeModal();
    }

    public function sortBy($field)
    {
        if ($this->detailTasksSortField === $field) {
            $this->detailTasksSortDirection =
                $this->detailTasksSortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->detailTasksSortDirection = 'asc';
        }

        $this->detailTasksSortField = $field;
    }

    public function getRowsProperty()
    {
        return $this->rowsQuery->paginate(5);
    }

    public function getRowsQueryProperty()
    {
        return $this->project
            ->tasks()
            ->orderBy(
                $this->detailTasksSortField,
                $this->detailTasksSortDirection
            )
            ->where('title', 'like', "%{$this->detailTasksSearch}%");
    }

    public function render()
    {
        return view('livewire.dashboard.projects.tasks-detail', [
            'detailTasks' => $this->rows,
        ]);
    }
}
