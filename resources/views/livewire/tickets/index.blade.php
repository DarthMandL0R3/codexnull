<div class="flex flex-col gap-6">
    <div>
        <flux:heading size="xl">ServiceNow Tickets</flux:heading>
        <flux:text class="mt-1">Track automation tickets from deletion approvals</flux:text>
    </div>

    <div class="flex items-center gap-3">
        <flux:select wire:model.live="statusFilter" class="w-full sm:max-w-44">
            <option value="">All statuses</option>
            <option value="open">Open</option>
            <option value="in_progress">In Progress</option>
            <option value="resolved">Resolved</option>
            <option value="closed">Closed</option>
        </flux:select>
    </div>

    <flux:table class="min-w-0 w-full overflow-x-auto">
        <flux:table.columns>
            <flux:table.column>Ticket #</flux:table.column>
            <flux:table.column>Snapshot</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column class="hidden sm:table-cell">Priority</flux:table.column>
            <flux:table.column class="hidden md:table-cell">Triggered</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($tickets as $ticket)
                <flux:table.row :key="$ticket->id">
                    <flux:table.cell class="font-medium font-mono">
                        <a href="{{ route('tickets.show', $ticket) }}" wire:navigate class="underline-offset-2 hover:underline">{{ $ticket->ticket_number }}</a>
                    </flux:table.cell>
                    <flux:table.cell class="text-zinc-500">{{ $ticket->deletionRequest->snapshot->name ?? '-' }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge :color="match($ticket->status) {
                            'open' => 'amber',
                            'in_progress' => 'blue',
                            'resolved' => 'emerald',
                            'closed' => 'zinc',
                            default => 'zinc',
                        }">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="hidden sm:table-cell capitalize text-zinc-500">{{ $ticket->priority }}</flux:table.cell>
                    <flux:table.cell class="hidden md:table-cell text-zinc-500">{{ $ticket->triggered_at?->format('Y-m-d') ?? $ticket->created_at->format('Y-m-d') }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="10" class="text-center text-zinc-400 py-8">No tickets found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div>{{ $tickets->links() }}</div>
</div>
