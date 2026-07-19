<?php

namespace Database\Seeders;

use App\Models\DeletionRequest;
use App\Models\ServiceNowTicket;
use App\Models\Setting;
use App\Models\Snapshot;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'sadmin@codexnull.test'],
            [
                'name' => 'Super Admin',
                'email' => 'sadmin@codexnull.test',
                'password' => 'peRA@212)',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $snapshots = Snapshot::factory(30)->create();
        Snapshot::factory(15)->pendingDeletion()->olderThan(90)->create();
        Snapshot::factory(5)->pendingDeletion()->olderThan(120)->create();

        $oldSnapshots = Snapshot::pendingDeletion()->get();

        foreach ($oldSnapshots as $snapshot) {
            $deletionRequest = DeletionRequest::factory()->create([
                'snapshot_id' => $snapshot->id,
                'owner_email' => $snapshot->owner_email,
            ]);

            if (\fake()->boolean(40)) {
                $deletionRequest->update(['status' => 'approved', 'approved_at' => now()]);

                ServiceNowTicket::factory()->create([
                    'deletion_request_id' => $deletionRequest->id,
                    'status' => \fake()->randomElement(['open', 'in_progress', 'resolved', 'closed']),
                    'triggered_at' => now(),
                    'resolved_at' => \fake()->boolean(50) ? now()->addHours(\fake()->randomNumber(2)) : null,
                ]);
            } elseif (\fake()->boolean(20)) {
                $deletionRequest->update(['status' => 'rejected', 'rejected_at' => now(), 'notes' => 'Retaining for compliance purposes.']);
            }
        }

        Setting::setValue('snapshot_retention_days', '90', 'Days before a snapshot is flagged for deletion');
        Setting::setValue('service_now_auto_create', 'true', 'Automatically create ServiceNow tickets on approval');
        Setting::setValue('approval_reminder_days', '7', 'Days after which to send approval reminder');
    }
}
