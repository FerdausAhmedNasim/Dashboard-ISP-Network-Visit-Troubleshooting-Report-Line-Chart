<?php

namespace App\Events;

use App\Models\Report;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ReportSubmitted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function broadcastOn()
    {
        return new Channel('admin-notifications');
    }

    public function broadcastAs()
    {
        return 'report.submitted';
    }

    public function broadcastWith()
    {
        return [
            'report' => [
                'id' => $this->report->id,
                'ticketId' => $this->report->ticketId,
                'technicianName' => $this->report->technicianName,
                'clientName' => $this->report->clientName,
                'status' => $this->report->status,
                'priority' => $this->report->priority,
                'created_at' => $this->report->created_at->toDateTimeString()
            ]
        ];
    }
}