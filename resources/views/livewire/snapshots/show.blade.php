<div class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <flux:button icon="arrow-left" :href="route('snapshots.index')" wire:navigate variant="ghost" />
        <div>
            <flux:heading size="xl" class="sm:!text-3xl font-extrabold tracking-tight text-cyan-600 dark:text-cyan-400 drop-shadow-sm">{{ $snapshot->name }}</flux:heading>
            <flux:text class="mt-1">Snapshot details</flux:text>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">General</flux:heading>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Resource Group</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->resource_group }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Subscription</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->subscription_id ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Region</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->region ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Disk Name</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->disk_name ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Disk Size</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->disk_size_gb ? $snapshot->disk_size_gb.' GB' : '-' }}</dd></div>
            </dl>
        </div>

        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">Ownership & Status</flux:heading>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Owner</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->owner_name ?? $snapshot->owner_email }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Email</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->owner_email }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Status</dt><dd><flux:badge :color="match($snapshot->status) { 'active' => 'emerald', 'pending_deletion' => 'amber', default => 'zinc' }">{{ str_replace('_', ' ', ucfirst($snapshot->status)) }}</flux:badge></dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Age</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->ageInDays() ? $snapshot->ageInDays().' days' : '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Azure Created</dt><dd class="text-blue-900 dark:text-blue-100">{{ $snapshot->azure_created_at?->format('Y-m-d') ?? '-' }}</dd></div>
            </dl>
        </div>
    </div>

    @if($snapshot->notes)
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-2 text-blue-900 dark:text-blue-100">Notes</flux:heading>
            <p class="text-sm text-zinc-600">{{ $snapshot->notes }}</p>
        </div>
    @endif

    <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
        <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">Deletion Requests</flux:heading>
        @if($snapshot->deletionRequests->count())
            <flux:table class="overflow-x-auto">
                <flux:table.columns>
                    <flux:table.column>Token</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                    <flux:table.column>Created</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($snapshot->deletionRequests as $req)
                        <flux:table.row>
                            <flux:table.cell class="font-mono text-xs">{{ $req->token }}</flux:table.cell>
                            <flux:table.cell><flux:badge :color="match($req->status) { 'approved' => 'emerald', 'rejected' => 'rose', default => 'amber' }">{{ ucfirst($req->status) }}</flux:badge></flux:table.cell>
                            <flux:table.cell>{{ $req->created_at->format('Y-m-d') }}</flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        @else
            <p class="text-sm text-zinc-400">No deletion requests yet.</p>
        @endif
    </div>
</div>
