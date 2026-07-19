<?php

namespace App\Livewire\Snapshots;

use App\Models\Snapshot;
use Livewire\Component;

class Show extends Component
{
    public Snapshot $snapshot;

    public function render()
    {
        return view('livewire.snapshots.show');
    }
}
