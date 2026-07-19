<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use Livewire\Component;

class Index extends Component
{
    public array $settings = [];

    public string $newKey = '';

    public string $newValue = '';

    public string $newDescription = '';

    public ?int $savedId = null;

    public function mount(): void
    {
        $this->settings = Setting::all()->toArray();
    }

    public function update(int $id): void
    {
        $setting = Setting::find($id);
        if ($setting) {
            $updated = collect($this->settings)->firstWhere('id', $id);
            $setting->update(['value' => $updated['value'] ?? '']);
            $this->savedId = $id;
        }
    }

    public function add(): void
    {
        $validated = $this->validate([
            'newKey' => 'required|string|max:255|unique:settings,key',
            'newValue' => 'required|string|max:65535',
            'newDescription' => 'nullable|string|max:65535',
        ]);

        $setting = Setting::create([
            'key' => $validated['newKey'],
            'value' => $validated['newValue'],
            'description' => $validated['newDescription'] ?? null,
        ]);

        $this->settings[] = $setting->toArray();
        $this->reset('newKey', 'newValue', 'newDescription');
    }

    public function delete(int $id): void
    {
        Setting::destroy($id);
        $this->settings = Setting::all()->toArray();
    }

    public function render()
    {
        return view('livewire.settings.index');
    }
}
