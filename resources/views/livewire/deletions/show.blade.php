<div class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <flux:button icon="arrow-left" :href="route('deletions.index')" wire:navigate variant="ghost" />
        <div>
            <flux:heading size="xl">Deletion Request #{{ $deletionRequest->id }}</flux:heading>
            <flux:text class="mt-1">For snapshot: {{ $deletionRequest->snapshot->name }}</flux:text>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">Request Details</flux:heading>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Snapshot</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->snapshot->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Owner Email</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->owner_email }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Status</dt><dd><flux:badge :color="match($deletionRequest->status) { 'approved' => 'emerald', 'rejected' => 'rose', default => 'amber' }">{{ ucfirst($deletionRequest->status) }}</flux:badge></dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Created</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->created_at->format('Y-m-d H:i') }}</dd></div>
                @if($deletionRequest->approved_at)
                    <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Approved At</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->approved_at->format('Y-m-d H:i') }}</dd></div>
                @endif
                @if($deletionRequest->rejected_at)
                    <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Rejected At</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->rejected_at->format('Y-m-d H:i') }}</dd></div>
                @endif
            </dl>
        </div>

        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">Snapshot Info</flux:heading>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Resource Group</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->snapshot->resource_group }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Region</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->snapshot->region ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Disk Size</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->snapshot->disk_size_gb ?? '-' }} GB</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Age</dt><dd class="text-blue-900 dark:text-blue-100">{{ $deletionRequest->snapshot->ageInDays() }} days</dd></div>
            </dl>
        </div>
    </div>

    @if($deletionRequest->notes)
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-2 text-blue-900 dark:text-blue-100">Notes</flux:heading>
            <p class="text-sm text-blue-600 dark:text-blue-300">{{ $deletionRequest->notes }}</p>
        </div>
    @endif

    <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
        <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">ServiceNow Ticket</flux:heading>
        @if($deletionRequest->serviceNowTicket)
            @php $ticket = $deletionRequest->serviceNowTicket; @endphp
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Ticket #</dt><dd><a href="{{ route('tickets.show', $ticket) }}" wire:navigate class="underline-offset-2 hover:underline font-mono text-accent">{{ $ticket->ticket_number }}</a></dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Status</dt><dd><flux:badge :color="match($ticket->status) { 'closed' => 'zinc', 'resolved' => 'emerald', 'in_progress' => 'blue', default => 'amber' }">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</flux:badge></dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Priority</dt><dd class="capitalize text-blue-900 dark:text-blue-100">{{ $ticket->priority }}</dd></div>
            </dl>
        @else
            <p class="text-sm text-blue-400 dark:text-blue-500">No ticket created yet.</p>
        @endif
    </div>
</div>
