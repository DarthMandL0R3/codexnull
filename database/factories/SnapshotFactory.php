<?php

namespace Database\Factories;

use App\Models\Snapshot;
use Illuminate\Database\Eloquent\Factories\Factory;

class SnapshotFactory extends Factory
{
    protected $model = Snapshot::class;

    public function definition(): array
    {
        return [
            'name' => 'snap-'.\fake()->unique()->bothify('??####'),
            'resource_group' => 'rg-'.\fake()->word(),
            'subscription_id' => \fake()->uuid(),
            'region' => \fake()->randomElement(['eastus', 'westeurope', 'northeurope', 'uksouth', 'westus2']),
            'azure_resource_id' => \fake()->uuid(),
            'disk_name' => 'disk-'.\fake()->word(),
            'disk_size_gb' => \fake()->randomElement([32, 64, 128, 256, 512]),
            'owner_email' => \fake()->safeEmail(),
            'owner_name' => \fake()->name(),
            'status' => 'active',
            'azure_created_at' => \fake()->dateTimeBetween('-2 years', '-1 day'),
        ];
    }

    public function pendingDeletion(): static
    {
        return $this->state(fn (array $attrs) => ['status' => 'pending_deletion']);
    }

    public function olderThan(int $days): static
    {
        return $this->state(fn (array $attrs) => [
            'azure_created_at' => now()->subDays($days + \fake()->randomNumber(2)),
        ]);
    }
}
