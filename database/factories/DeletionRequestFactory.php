<?php

namespace Database\Factories;

use App\Models\DeletionRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeletionRequestFactory extends Factory
{
    protected $model = DeletionRequest::class;

    public function definition(): array
    {
        return [
            'snapshot_id' => 1,
            'owner_email' => \fake()->safeEmail(),
            'token' => \fake()->sha256(),
            'status' => 'pending',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attrs) => [
            'status' => 'approved',
            'approved_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attrs) => [
            'status' => 'rejected',
            'rejected_at' => now(),
            'notes' => 'Retaining for compliance purposes.',
        ]);
    }
}
