<?php

namespace App\Livewire\Deletions;

use App\Models\DeletionRequest;
use Livewire\Component;

class Show extends Component
{
    public DeletionRequest $deletionRequest;

    public function render()
    {
        return view('livewire.deletions.show');
    }
}
