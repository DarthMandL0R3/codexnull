<div class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <flux:button icon="arrow-left" :href="route('snapshots.index')" wire:navigate variant="ghost" />
        <div>
            <flux:heading size="xl">Import Snapshots</flux:heading>
            <flux:text class="mt-1">Upload a CSV or JSON file to bulk-import snapshots</flux:text>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-neutral-300 bg-white p-6 sm:p-10 lg:p-16 dark:border-neutral-600 dark:bg-zinc-900">
        <div class="mb-4 rounded-full bg-blue-50 p-4 dark:bg-blue-900/30">
            <flux:icon name="arrow-up-tray" class="size-8 text-blue-500" />
        </div>
        <flux:heading size="base" class="sm:!text-lg mb-1 text-center">Drag & drop your file here</flux:heading>
        <flux:text class="mb-6">or click to browse. Supports CSV and JSON formats.</flux:text>
        <flux:button icon="document" variant="primary">Browse Files</flux:button>
        <flux:text class="mt-4 text-xs">Expected columns: name, resource_group, owner_email, azure_created_at, region, disk_size_gb</flux:text>
    </div>
</div>
