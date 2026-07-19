<?php

namespace App\Livewire;

use App\Models\DeletionRequest;
use App\Models\ServiceNowTicket;
use App\Models\Snapshot;
use Livewire\Component;

class Dashboard extends Component
{
    public int $totalSnapshots = 0;

    public int $activeSnapshots = 0;

    public int $pendingDeletion = 0;

    public int $pendingApprovals = 0;

    public int $approvedDeletions = 0;

    public int $rejectedRequests = 0;

    public int $openTickets = 0;

    public float $deletionRate = 0;

    public float $approvalRate = 0;

    public array $monthlyData = [];

    public array $statusBreakdown = [];

    public function mount(): void
    {
        $this->totalSnapshots = Snapshot::withTrashed()->count();
        $this->activeSnapshots = Snapshot::active()->count();
        $this->pendingDeletion = Snapshot::pendingDeletion()->count();
        $this->pendingApprovals = DeletionRequest::pending()->count();
        $this->approvedDeletions = DeletionRequest::approved()->count();
        $this->rejectedRequests = DeletionRequest::where('status', 'rejected')->count();
        $this->openTickets = ServiceNowTicket::whereIn('status', ['open', 'in_progress'])->count();

        $totalRequests = DeletionRequest::count();
        $this->deletionRate = $totalRequests > 0
            ? round(($this->approvedDeletions / $totalRequests) * 100, 1)
            : 0;
        $this->approvalRate = $totalRequests > 0
            ? round((DeletionRequest::whereIn('status', ['approved', 'rejected'])->count() / max($totalRequests, 1)) * 100, 1)
            : 0;

        $this->monthlyData = Snapshot::selectRaw("strftime('%Y-%m', azure_created_at) as month, count(*) as total")
            ->whereNotNull('azure_created_at')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $this->statusBreakdown = [
            'Active' => Snapshot::active()->count(),
            'Pending Deletion' => Snapshot::pendingDeletion()->count(),
            'Deleted' => Snapshot::onlyTrashed()->count(),
        ];
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
