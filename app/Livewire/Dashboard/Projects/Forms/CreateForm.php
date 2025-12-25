<?php

namespace App\Livewire\Dashboard\Projects\Forms;

use Livewire\Form;
use App\Models\project;
use Livewire\Attributes\Rule;

class CreateForm extends Form
{
    #[Rule('required|string|unique:projects,name')]
    public $name = '';

    #[Rule('required|string')]
    public $description = '';

    #[Rule('required|string')]
    public $status = '';

    public function save()
    {
        $this->validate();

        $project = project::create($this->except([]));

        $this->reset();

        return $project;
    }
}
