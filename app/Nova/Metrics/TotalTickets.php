<?php

namespace App\Nova\Metrics;

use App\Models\Ticket;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Value;

class TotalTickets extends Value
{
    public function calculate(NovaRequest $request)
    {
        return $this->count($request, Ticket::class);
    }

    public function ranges(): array
    {
        return [
            30 => '30 Days',
            'TODAY' => 'Today',
            'MTD' => 'Month To Date',
        ];
    }

    public function uriKey(): string { return 'total-tickets'; }
}