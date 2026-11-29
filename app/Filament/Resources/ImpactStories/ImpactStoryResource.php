<?php

namespace App\Filament\Resources\ImpactStories;

use App\Filament\Resources\ImpactStories\Pages\CreateImpactStory;
use App\Filament\Resources\ImpactStories\Pages\EditImpactStory;
use App\Filament\Resources\ImpactStories\Pages\ListImpactStories;
use App\Filament\Resources\ImpactStories\Schemas\ImpactStoryForm;
use App\Filament\Resources\ImpactStories\Tables\ImpactStoriesTable;
use App\Models\ImpactStory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ImpactStoryResource extends Resource
{
    protected static ?string $model = ImpactStory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Impact Story';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ImpactStoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ImpactStoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListImpactStories::route('/'),
            'create' => CreateImpactStory::route('/create'),
            'edit' => EditImpactStory::route('/{record}/edit'),
        ];
    }
}
