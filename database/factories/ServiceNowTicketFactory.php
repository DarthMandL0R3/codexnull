<?php

namespace Database\Factories;

use App\Models\ServiceNowTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceNowTicketFactory extends Factory
{
    protected $model = ServiceNowTicket::class;

    public function definition(): array
    {
        return [
            'deletion_request_id' => 1,
            'ticket_number' => 'SNC'.\fake()->unique()->bothify('#######'),
            'status' => \fake()->randomElement(['open', 'in_progress', 'resolved', 'closed']),
            'priority' => \fake()->randomElement(['low', 'medium', 'high', 'critical']),
            'payload' => ['request' => 'Delete snapshot', 'automation' => true],
            'triggered_at' => now(),
        ];
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attrs) => [
            'status' => 'resolved',
            'resolved_at' => now()->addHours(\fake()->randomNumber(2)),
            'response' => ['result' => 'success', 'deleted' => true],
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attrs) => [
            'status' => 'closed',
            'resolved_at' => now()->addHours(\fake()->randomNumber(2)),
            'response' => ['result' => 'success', 'deleted' => true],
        ]);
    }
}
