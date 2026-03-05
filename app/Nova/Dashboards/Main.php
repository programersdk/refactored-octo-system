<?php

namespace App\Nova\Dashboards;

use App\Nova\Ticket;
use App\Nova\Metrics\TotalTickets;
use App\Nova\Metrics\TicketsByStatus;
use App\Nova\Metrics\TicketsByPriority;
use Laravel\Nova\Dashboards\Main as Dashboard;

class Main extends Dashboard
{
    /**
     * Get the cards for the dashboard.
     */
    public function cards(): array
    {
        return [
            // Row 1: Metrics (Teeno 1/3 width mein)
            (new TotalTickets)->width('1/3'),
            (new TicketsByStatus)->width('1/3'),
            (new TicketsByPriority)->width('1/3'),

            // Row 2: Urgent Tickets List (Niche list show hogi)
        ];
    }
}