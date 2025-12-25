<?php

namespace App\Livewire\Dashboard\Projects\Forms;

use Livewire\Form;
use App\Models\project;
use Illuminate\Validation\Rule;

class UpdateForm extends Form
{
    public ?project $project;

    public $name = '';

    public $description = '';

    public $status = '';

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                Rule::unique('projects', 'name')->ignore($this->project),
            ],
            'description' => ['required', 'string'],
            'status' => ['required', 'string'],
        ];
    }

    public function setproject(project $project)
    {
        $this->project = $project;

        $this->name = $project->name;
        $this->description = $project->description;
        $this->status = $project->status;
    }

    public function save()
    {
        $this->validate();

        $this->project->update($this->except(['project']));
    }
}
