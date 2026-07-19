<?php

namespace App\Livewire\Deletions;

use App\Models\DeletionRequest;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function render()
    {
        $requests = DeletionRequest::with('snapshot')
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.deletions.index', compact('requests'));
    }
}
