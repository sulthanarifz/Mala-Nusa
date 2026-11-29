<?php

namespace App\Filament\Widgets;

use App\Models\ContactSubmission;
use App\Models\Experience;
use App\Models\ImpactStory;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Experiences',
                Experience::count()
            )
                ->description(
                    Experience::where('published', true)->count()
                    . ' Published'
                )
                ->icon('heroicon-o-map'),

            Stat::make(
                'Impact Stories',
                ImpactStory::count()
            )
                ->description(
                    ImpactStory::where('is_visible', true)->count()
                    . ' Visible'
                )
                ->icon('heroicon-o-book-open'),

            Stat::make(
                'New Messages',
                ContactSubmission::where('status', 'new')->count()
            )
                ->description('Needs review')
                ->icon('heroicon-o-envelope'),
        ];
    }

    protected static ?int $sort = 2;
}
