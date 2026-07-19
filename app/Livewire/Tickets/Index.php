<?php

namespace App\Livewire\Tickets;

use App\Models\ServiceNowTicket;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function render()
    {
        $tickets = ServiceNowTicket::with('deletionRequest.snapshot')
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.tickets.index', compact('tickets'));
    }
}
