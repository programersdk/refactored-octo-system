<?php

namespace App\Nova;

use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Badge;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Http\Requests\NovaRequest;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Ticket extends Resource 
{
    /**
     * The model the resource corresponds to.
     */
    public static $model = \App\Models\Ticket::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     */
    public static $title = 'title';

    /**
     * The columns that should be searched.
     */
    public static $search = ['id', 'title', 'description'];

    /**
     * Get the fields displayed by the resource.
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            BelongsTo::make('User', 'user', User::class)
                ->sortable(),

            Text::make('Title')
                ->rules('required', 'max:255')
                ->sortable(),

            Textarea::make('Description')
                ->rules('required')
                ->hideFromIndex(), // Index list ko saaf rakhne ke liye

            // Pro Style Status Badges
            Badge::make('Status')->map([
                'open'    => 'success',
                'pending' => 'warning',
                'closed'  => 'info',
            ])->sortable(),

            // Pro Style Priority Badges
            Badge::make('Priority')->map([
                'low'    => 'info',
                'medium' => 'warning',
                'high'   => 'danger',
            ])->sortable(),

            Select::make('Category')->options([
                'technical' => 'Technical Support',
                'billing'   => 'Billing Issue',
                'general'   => 'General Inquiry',
            ])->displayUsingLabels(),
        ];
    }

    /**
     * Build an "index" query for the given resource.
     * Isko simple rakhne se aapko "All Data" nazar aayega.
     */
    public static function indexQuery(NovaRequest $request, Builder $query): Builder
    {
        // Sab data dikhane ke liye sirf query return kar dein
        return $query;
    }
}