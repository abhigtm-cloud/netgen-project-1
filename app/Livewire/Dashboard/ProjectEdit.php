<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\project;
use Illuminate\Support\Collection;
use App\Livewire\Dashboard\Projects\Forms\UpdateForm;

class ProjectEdit extends Component
{
    public ?project $project = null;

    public UpdateForm $form;

    public function mount(project $project)
    {
        $this->authorize('view-any', project::class);

        $this->project = $project;

        $this->form->setproject($project);
    }

    public function save()
    {
        $this->authorize('update', $this->project);

        $this->validate();

        $this->form->save();

        $this->dispatch('saved');
    }

    public function render()
    {
        return view('livewire.dashboard.projects.edit', []);
    }
}
