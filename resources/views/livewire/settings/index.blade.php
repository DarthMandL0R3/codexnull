<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <flux:heading size="xl">Systems Settings</flux:heading>
            <flux:text class="mt-1">System configuration for snapshot management</flux:text>
        </div>
        <flux:modal.trigger name="add-setting">
            <flux:button icon="plus" variant="primary" class="self-start sm:self-auto">Add Setting</flux:button>
        </flux:modal.trigger>
    </div>

    @if(count($settings))
        <div class="flex flex-col gap-3">
            @foreach($settings as $i => $setting)
                @php
                    $label = Str::of($setting['key'])->replace('_', ' ')->title();
                    $isNumeric = is_numeric($setting['value']);
                    $isBool = in_array(strtolower($setting['value']), ['true', 'false', '1', '0'], true);
                @endphp

                <div
                    wire:key="setting-{{ $setting['id'] }}"
                    @class([
                        'rounded-xl border p-5 transition-colors duration-300',
                        'border-blue-200 bg-white dark:border-blue-800 dark:bg-blue-900/60' => $savedId !== $setting['id'],
                        'border-cyan-300 bg-cyan-50 dark:border-cyan-700 dark:bg-cyan-900/20' => $savedId === $setting['id'],
                    ])
                >
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-base font-semibold text-blue-900 dark:text-blue-100">{{ $label }}</h3>
                            @if($setting['description'])
                                <p class="mt-0.5 text-sm text-blue-500 dark:text-blue-400">{{ $setting['description'] }}</p>
                            @endif
                            <code class="mt-1 inline-block text-xs text-blue-400 dark:text-blue-500">{{ $setting['key'] }}</code>
                        </div>

                        <div class="flex items-center gap-3">
                            @if($isBool)
                                <label class="relative inline-flex cursor-pointer items-center">
                                    <input
                                        type="checkbox"
                                        class="peer sr-only"
                                        wire:model.live="settings.{{ $i }}.value"
                                        true-value="true"
                                        false-value="false"
                                    >
                                    <div class="peer h-6 w-11 rounded-full bg-blue-300 after:absolute after:start-[2px] after:top-[2px] after:size-5 after:rounded-full after:bg-white after:transition-all peer-checked:bg-cyan-500 peer-checked:after:translate-x-full peer-focus:outline-none dark:bg-blue-600"></div>
                                </label>
                                <span class="text-sm font-medium text-blue-700 dark:text-blue-300">
                                    {{ strtolower($settings[$i]['value']) === 'true' || $settings[$i]['value'] === '1' ? 'On' : 'Off' }}
                                </span>
                            @elseif($isNumeric)
                                <div class="flex items-center gap-2">
                                    <input
                                        wire:model="settings.{{ $i }}.value"
                                        type="number"
                                        class="w-24 rounded-lg border border-blue-300 bg-white px-3 py-2 text-sm text-blue-900 focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 dark:border-blue-600 dark:bg-blue-950 dark:text-blue-100"
                                    >
                                    <span class="text-sm text-blue-500 dark:text-blue-400">days</span>
                                </div>
                            @else
                                <input
                                    wire:model="settings.{{ $i }}.value"
                                    type="text"
                                    class="w-full sm:w-64 rounded-lg border border-blue-300 bg-white px-3 py-2 text-sm text-blue-900 focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 dark:border-blue-600 dark:bg-blue-950 dark:text-blue-100"
                                >
                            @endif

                            <flux:button wire:click="update({{ $setting['id'] }})" icon="check" size="sm" variant="primary" class="!p-1.5 shrink-0" title="Save"></flux:button>
                            <flux:button wire:click="delete({{ $setting['id'] }})" wire:confirm="Delete this setting?" icon="trash" size="sm" variant="danger" class="!p-1.5 shrink-0" title="Delete"></flux:button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-xl border border-dashed border-blue-300 bg-blue-50 p-10 text-center dark:border-blue-700 dark:bg-blue-900/30">
            <p class="text-blue-500 dark:text-blue-400">No settings configured yet.</p>
        </div>
    @endif

    <flux:modal name="add-setting" class="w-full max-w-lg">
        <flux:heading size="lg" class="mb-4">Add Setting</flux:heading>

        <div class="flex flex-col gap-4">
            <flux:field>
                <flux:label>Key</flux:label>
                <flux:input wire:model="newKey" placeholder="e.g. retention_days" />
                <flux:error name="newKey" />
            </flux:field>

            <flux:field>
                <flux:label>Value</flux:label>
                <flux:input wire:model="newValue" placeholder="e.g. 90" />
                <flux:error name="newValue" />
            </flux:field>

            <flux:field>
                <flux:label>Description</flux:label>
                <flux:textarea wire:model="newDescription" placeholder="Optional description" />
                <flux:error name="newDescription" />
            </flux:field>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <flux:modal.close>
                <flux:button variant="ghost">Cancel</flux:button>
            </flux:modal.close>
            <flux:button wire:click="add" variant="primary">Add</flux:button>
        </div>
    </flux:modal>
</div>