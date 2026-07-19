<div class="flex flex-col gap-6">
    <div>
        @php
            $hour = now()->hour;
            $greeting = match (true) {
                $hour < 12 => __('Good morning'),
                $hour < 17 => __('Good afternoon'),
                default => __('Good evening'),
            };
        @endphp
        <div class="flex items-start gap-4">
            <div class="mt-2 h-12 w-1.5 shrink-0 rounded-full bg-gradient-to-b from-cyan-400 to-blue-500" aria-hidden="true"></div>
            <div class="space-y-1">
                <flux:heading size="lg" class="sm:!text-2xl font-light text-zinc-400">{{ $greeting }},</flux:heading>
                <flux:heading size="xl" class="sm:!text-3xl !leading-tight">{{ auth()->user()->name }}</flux:heading>
                <flux:text class="!mt-3 text-zinc-500 dark:text-zinc-400">{{ __('Azure Snapshot Management Dashboard') }}</flux:text>
            </div>
        </div>
    </div>

    <div class="grid gap-3 sm:gap-4 grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col gap-1 sm:gap-2 rounded-xl border border-blue-200 bg-white p-4 sm:p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:text class="text-xs sm:text-sm text-blue-600 dark:text-blue-400 font-medium">Total Snapshots</flux:text>
            <div class="flex items-baseline gap-1 sm:gap-2">
                <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-blue-900 dark:text-blue-100">{{ number_format($totalSnapshots) }}</span>
                <span class="text-xs sm:text-sm text-blue-400 dark:text-blue-500">all time</span>
            </div>
        </div>

        <div class="flex flex-col gap-1 sm:gap-2 rounded-xl border border-blue-200 bg-white p-4 sm:p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:text class="text-xs sm:text-sm text-amber-600 dark:text-amber-400 font-medium">Pending Deletion</flux:text>
            <div class="flex items-baseline gap-1 sm:gap-2">
                <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-amber-700 dark:text-amber-300">{{ number_format($pendingDeletion) }}</span>
                <span class="text-xs sm:text-sm text-amber-500 dark:text-amber-500">&gt; 90 days</span>
            </div>
        </div>

        <div class="flex flex-col gap-1 sm:gap-2 rounded-xl border border-blue-200 bg-white p-4 sm:p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:text class="text-xs sm:text-sm text-cyan-600 dark:text-cyan-400 font-medium">Pending Approvals</flux:text>
            <div class="flex items-baseline gap-1 sm:gap-2">
                <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-cyan-700 dark:text-cyan-300">{{ number_format($pendingApprovals) }}</span>
                <span class="text-xs sm:text-sm text-cyan-500 dark:text-cyan-500">awaiting</span>
            </div>
        </div>

        <div class="flex flex-col gap-1 sm:gap-2 rounded-xl border border-blue-200 bg-white p-4 sm:p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:text class="text-xs sm:text-sm text-rose-600 dark:text-rose-400 font-medium">Open Tickets</flux:text>
            <div class="flex items-baseline gap-1 sm:gap-2">
                <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-rose-700 dark:text-rose-300">{{ number_format($openTickets) }}</span>
                <span class="text-xs sm:text-sm text-rose-500 dark:text-rose-500">in ServiceNow</span>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-1 text-blue-900 dark:text-blue-100">Snapshot Status Breakdown</flux:heading>
            <flux:text class="mb-4 text-blue-500 dark:text-blue-400">Distribution across lifecycle states</flux:text>
            <div class="flex flex-col gap-3">
                @foreach ($statusBreakdown as $label => $count)
                    @php
                        $percentage = $totalSnapshots > 0 ? round(($count / $totalSnapshots) * 100, 1) : 0;
                        $barColor = match ($label) {
                            'Active' => 'bg-blue-500',
                            'Pending Deletion' => 'bg-amber-400',
                            'Deleted' => 'bg-zinc-300',
                            default => 'bg-zinc-400',
                        };
                    @endphp
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="w-14 sm:w-36 shrink-0 text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 truncate">{{ $label }}</span>
                        <div class="flex-1 rounded-full bg-zinc-100 dark:bg-zinc-800 min-w-0">
                            <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="w-10 sm:w-20 shrink-0 text-right text-xs sm:text-sm font-medium">{{ number_format($count) }}</span>
                        <span class="w-8 sm:w-12 shrink-0 text-right text-xs text-zinc-400">{{ $percentage }}%</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-blue-200 bg-white p-5 dark:border-blue-800 dark:bg-blue-900/60">
            <flux:heading size="lg" class="mb-1 text-blue-900 dark:text-blue-100">Approval Flow</flux:heading>
            <flux:text class="mb-4 text-blue-500 dark:text-blue-400">Deletion request outcomes</flux:text>
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-2 sm:gap-3">
                    <span class="w-14 sm:w-36 shrink-0 text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 truncate">Approved</span>
                    <div class="flex-1 rounded-full bg-zinc-100 dark:bg-zinc-800 min-w-0">
                        <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $deletionRate }}%"></div>
                    </div>
                    <span class="w-10 sm:w-20 shrink-0 text-right text-xs sm:text-sm font-medium">{{ number_format($approvedDeletions) }}</span>
                    <span class="w-8 sm:w-12 shrink-0 text-right text-xs text-zinc-400">{{ $deletionRate }}%</span>
                </div>
                <div class="flex items-center gap-2 sm:gap-3">
                    <span class="w-14 sm:w-36 shrink-0 text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 truncate">Rejected</span>
                    <div class="flex-1 rounded-full bg-zinc-100 dark:bg-zinc-800 min-w-0">
                        <div class="bg-rose-400 h-2 rounded-full" style="width: {{ $rejectedRequests > 0 ? round(($rejectedRequests / max($totalSnapshots, 1)) * 100, 1) : 0 }}%"></div>
                    </div>
                    <span class="w-10 sm:w-20 shrink-0 text-right text-xs sm:text-sm font-medium">{{ number_format($rejectedRequests) }}</span>
                    <span class="w-8 sm:w-12 shrink-0 text-right text-xs text-zinc-400">{{ $rejectedRequests > 0 ? round(($rejectedRequests / max($totalSnapshots, 1)) * 100, 1) : 0 }}%</span>
                </div>
                <div class="flex items-center gap-2 sm:gap-3">
                    <span class="w-14 sm:w-36 shrink-0 text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 truncate">Pending</span>
                    <div class="flex-1 rounded-full bg-zinc-100 dark:bg-zinc-800 min-w-0">
                        <div class="bg-blue-400 h-2 rounded-full" style="width: {{ $pendingApprovals > 0 ? round(($pendingApprovals / max($totalSnapshots, 1)) * 100, 1) : 0 }}%"></div>
                    </div>
                    <span class="w-10 sm:w-20 shrink-0 text-right text-xs sm:text-sm font-medium">{{ number_format($pendingApprovals) }}</span>
                    <span class="w-8 sm:w-12 shrink-0 text-right text-xs text-zinc-400">{{ $pendingApprovals > 0 ? round(($pendingApprovals / max($totalSnapshots, 1)) * 100, 1) : 0 }}%</span>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-blue-100 pt-4 dark:border-blue-800">
                <div>
                    <flux:text class="text-xs">Deletion Rate</flux:text>
                    <p class="text-xl font-semibold">{{ $deletionRate }}%</p>
                </div>
                <div>
                    <flux:text class="text-xs">Approval Response Rate</flux:text>
                    <p class="text-xl font-semibold">{{ $approvalRate }}%</p>
                </div>
            </div>
        </div>
    </div>
</div>
