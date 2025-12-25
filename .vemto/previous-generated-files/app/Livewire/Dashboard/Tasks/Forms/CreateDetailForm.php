<?php

namespace App\Livewire\Dashboard\Tasks\Forms;

use Livewire\Form;
use App\Models\Task;
use Livewire\Attributes\Rule;

class CreateDetailForm extends Form
{
    public $project_id = null;

    #[Rule('required|string')]
    public $title = '';

    #[Rule('required|string')]
    public $description = '';

    #[Rule('required|string')]
    public $status = '';

    #[Rule('nullable|date')]
    public $deleted_at = '';

    public function save()
    {
        $this->validate();

        $task = Task::create($this->except([]));

        $this->reset();

        return $task;
    }
}
