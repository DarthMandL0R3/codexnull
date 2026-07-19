<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Snapshots</flux:heading>
            <flux:text class="mt-1">Manage Azure disk snapshots</flux:text>
        </div>
        <div class="flex gap-3">
            <flux:button :href="route('snapshots.import')" icon="arrow-up-tray" wire:navigate class="text-xs sm:text-sm">Import</flux:button>
            <flux:button icon="plus" variant="primary" class="text-xs sm:text-sm">Add Snapshot</flux:button>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <flux:input icon="magnifying-glass" placeholder="Search snapshots..." wire:model.live.debounce="search" class="w-full sm:max-w-sm" />
        <flux:select wire:model.live="statusFilter" class="w-full sm:max-w-40">
            <option value="">All statuses</option>
            <option value="active">Active</option>
            <option value="pending_deletion">Pending Deletion</option>
        </flux:select>
    </div>

    <flux:table class="min-w-0 w-full overflow-x-auto">
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column class="hidden sm:table-cell">Resource Group</flux:table.column>
            <flux:table.column class="hidden md:table-cell">Region</flux:table.column>
            <flux:table.column class="hidden lg:table-cell">Owner</flux:table.column>
            <flux:table.column class="hidden sm:table-cell">Age</flux:table.column>
            <flux:table.column>Status</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($snapshots as $snapshot)
                <flux:table.row :key="$snapshot->id">
                    <flux:table.cell class="font-medium">
                        <a href="{{ route('snapshots.show', $snapshot) }}" wire:navigate class="underline-offset-2 hover:underline">{{ $snapshot->name }}</a>
                    </flux:table.cell>
                    <flux:table.cell class="hidden sm:table-cell text-zinc-500">{{ $snapshot->resource_group }}</flux:table.cell>
                    <flux:table.cell class="hidden md:table-cell text-zinc-500">{{ $snapshot->region }}</flux:table.cell>
                    <flux:table.cell class="hidden lg:table-cell text-zinc-500 truncate max-w-40">{{ $snapshot->owner_email }}</flux:table.cell>
                    <flux:table.cell class="hidden sm:table-cell text-zinc-500">{{ $snapshot->ageInDays() ? $snapshot->ageInDays().' days' : '-' }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge class="whitespace-nowrap" :color="match($snapshot->status) {
                            'active' => 'emerald',
                            'pending_deletion' => 'amber',
                            default => 'zinc',
                        }">{{ str_replace('_', ' ', ucfirst($snapshot->status)) }}</flux:badge>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="10" class="text-center text-zinc-400 py-8">No snapshots found.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div>{{ $snapshots->links() }}</div>
</div>
