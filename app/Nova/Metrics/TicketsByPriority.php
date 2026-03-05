<?php

namespace App\Nova\Metrics;

use App\Models\Ticket;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Partition;

class TicketsByPriority extends Partition
{
    public function calculate(NovaRequest $request)
    {
        return $this->count($request, Ticket::class, 'priority')
            ->colors([
                'high'   => '#ef4444',
                'medium' => '#f59e0b',
                'low'    => '#94a3b8',
            ]);
    }

    public function uriKey(): string { return 'tickets-by-priority'; }
}