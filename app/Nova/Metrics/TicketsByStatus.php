<?php

namespace App\Nova\Metrics;

use App\Models\Ticket;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Partition;

class TicketsByStatus extends Partition
{
    public function calculate(NovaRequest $request)
    {
        return $this->count($request, Ticket::class, 'status')
            ->colors([
                'open'   => '#10b981',
                'closed' => '#64748b',
                'pending' => '#f59e0b',
            ]);
    }

    public function uriKey(): string { return 'tickets-by-status'; }
}