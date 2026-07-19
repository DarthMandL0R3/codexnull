<div class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <flux:button icon="arrow-left" :href="route('tickets.index')" wire:navigate variant="ghost" />
        <div>
            <flux:heading size="xl">Ticket {{ $serviceNowTicket->ticket_number }}</flux:heading>
            <flux:text class="mt-1">ServiceNow automation ticket</flux:text>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">Ticket Details</flux:heading>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Ticket Number</dt><dd class="font-mono text-blue-900 dark:text-blue-100">{{ $serviceNowTicket->ticket_number }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Status</dt><dd><flux:badge :color="match($serviceNowTicket->status) { 'open' => 'amber', 'in_progress' => 'blue', 'resolved' => 'emerald', 'closed' => 'zinc', default => 'zinc' }">{{ str_replace('_', ' ', ucfirst($serviceNowTicket->status)) }}</flux:badge></dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Priority</dt><dd class="capitalize text-blue-900 dark:text-blue-100">{{ $serviceNowTicket->priority }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Triggered At</dt><dd class="text-blue-900 dark:text-blue-100">{{ $serviceNowTicket->triggered_at?->format('Y-m-d H:i') ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Resolved At</dt><dd class="text-blue-900 dark:text-blue-100">{{ $serviceNowTicket->resolved_at?->format('Y-m-d H:i') ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-4 text-blue-900 dark:text-blue-100">Related Deletion Request</flux:heading>
            @if($serviceNowTicket->deletionRequest)
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Snapshot</dt><dd><a href="{{ route('snapshots.show', $serviceNowTicket->deletionRequest->snapshot) }}" wire:navigate class="underline-offset-2 hover:underline text-accent">{{ $serviceNowTicket->deletionRequest->snapshot->name }}</a></dd></div>
                    <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Owner</dt><dd class="text-blue-900 dark:text-blue-100">{{ $serviceNowTicket->deletionRequest->owner_email }}</dd></div>
                    <div class="flex justify-between"><dt class="text-blue-500 dark:text-blue-400">Approval Status</dt><dd><flux:badge :color="match($serviceNowTicket->deletionRequest->status) { 'approved' => 'emerald', 'rejected' => 'rose', default => 'amber' }">{{ ucfirst($serviceNowTicket->deletionRequest->status) }}</flux:badge></dd></div>
                </dl>
            @else
                <p class="text-sm text-blue-400 dark:text-blue-500">No related deletion request.</p>
            @endif
        </div>
    </div>

    @if($serviceNowTicket->payload)
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-2 text-blue-900 dark:text-blue-100">Payload</flux:heading>
            <pre class="overflow-auto rounded-lg bg-blue-50 p-4 text-xs dark:bg-blue-950"><code class="text-blue-800 dark:text-blue-200">{{ json_encode($serviceNowTicket->payload, JSON_PRETTY_PRINT) }}</code></pre>
        </div>
    @endif

    @if($serviceNowTicket->response)
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-2 text-blue-900 dark:text-blue-100">Response</flux:heading>
            <pre class="overflow-auto rounded-lg bg-blue-50 p-4 text-xs dark:bg-blue-950"><code class="text-blue-800 dark:text-blue-200">{{ json_encode($serviceNowTicket->response, JSON_PRETTY_PRINT) }}</code></pre>
        </div>
    @endif
</div>
