<?php

namespace App\Filament\Resources\ImpactStories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ImpactStoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->searchable(),

                TextColumn::make('title')
                    ->searchable(),

                TextColumn::make('coming_date')
                    ->dateTime('M Y')
                    ->searchable(),

                TextColumn::make('is_visible')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->dateTime('d M Y, H:i'),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->dateTime('d M Y, H:i'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->label('Delete')
                    ->icon('heroicon-o-trash')
                    ->extraAttributes([
                        'class' => 'light-danger-action'
                    ]),
            ]);
    }
}
