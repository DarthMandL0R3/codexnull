<div class="flex flex-col gap-6">
    <div>
        <flux:heading size="xl">Deletion Requests</flux:heading>
        <flux:text class="mt-1">Track snapshot deletion approvals</flux:text>
    </div>

    <div class="flex items-center gap-3">
        <flux:select wire:model.live="statusFilter" class="w-full sm:max-w-40">
            <option value="">All statuses</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </flux:select>
    </div>

    <flux:table class="min-w-0 w-full overflow-x-auto">
        <flux:table.columns>
            <flux:table.column>Snapshot</flux:table.column>
            <flux:table.column class="hidden sm:table-cell">Owner</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column>Created</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($requests as $request)
                <flux:table.row :key="$request->id">
                    <flux:table.cell class="font-medium">
                        <a href="{{ route('deletions.show', $request) }}" wire:navigate class="underline-offset-2 hover:underline">{{ $request->snapshot->name }}</a>
                    </flux:table.cell>
                    <flux:table.cell class="hidden sm:table-cell text-zinc-500 truncate max-w-48">{{ $request->owner_email }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge :color="match($request->status) {
                            'approved' => 'emerald',
                            'rejected' => 'rose',
                            default => 'amber',
                        }">{{ ucfirst($request->status) }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="text-zinc-500">{{ $request->created_at->format('Y-m-d') }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="10" class="text-center text-zinc-400 py-8">No deletion requests found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div>{{ $requests->links() }}</div>
</div>
