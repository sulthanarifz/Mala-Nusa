<?php

namespace App\Filament\Resources\ImpactStories\Pages;

use App\Filament\Resources\ImpactStories\ImpactStoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListImpactStories extends ListRecords
{
    protected static string $resource = ImpactStoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
