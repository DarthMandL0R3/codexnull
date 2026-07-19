<?php

namespace App\Livewire\Snapshots;

use App\Models\Snapshot;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public function render()
    {
        $snapshots = Snapshot::query()
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('resource_group', 'like', "%{$this->search}%")
                    ->orWhere('owner_email', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.snapshots.index', compact('snapshots'));
    }
}
