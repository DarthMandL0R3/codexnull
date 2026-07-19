<?php

namespace App\Livewire\Tickets;

use App\Models\ServiceNowTicket;
use Livewire\Component;

class Show extends Component
{
    public ServiceNowTicket $serviceNowTicket;

    public function render()
    {
        return view('livewire.tickets.show');
    }
}
