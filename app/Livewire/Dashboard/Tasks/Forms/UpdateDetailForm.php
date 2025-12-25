<?php

namespace App\Livewire\Dashboard\Tasks\Forms;

use Livewire\Form;
use App\Models\Task;
use Livewire\Attributes\Rule;

class UpdateDetailForm extends Form
{
    public ?Task $task;

    public $title = '';

    public $description = '';

    public $status = '';

    public $deleted_at = '';

    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'status' => ['required', 'string'],
            'deleted_at' => ['nullable', 'date'],
        ];
    }

    public function setTask(Task $task)
    {
        $this->task = $task;

        $this->title = $task->title;
        $this->description = $task->description;
        $this->status = $task->status;
        $this->deleted_at = $task->deleted_at;
    }

    public function save()
    {
        $this->validate();

        $this->task->update($this->except(['task']));
    }
}
