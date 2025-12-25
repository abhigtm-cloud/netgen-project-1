<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Collection;
use App\Livewire\Dashboard\Projects\Forms\CreateForm;

class ProjectCreate extends Component
{
    use WithFileUploads;

    public CreateForm $form;

    public function mount()
    {
    }

    public function save()
    {
        $this->authorize('create', project::class);

        $this->validate();

        $project = $this->form->save();

        return redirect()->route('dashboard.projects.edit', $project);
    }

    public function render()
    {
        return view('livewire.dashboard.projects.create', []);
    }
}
