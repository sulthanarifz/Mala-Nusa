<?php

namespace App\Filament\Resources\Experiences\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ExperiencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('coverImage.image')
                    ->label('Cover')
                    ->disk('public')
                    ->square()
                    ->toggleable(),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('duration')
                    ->label('Duration')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('price')
                    ->label('Price')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('published')
                    ->label('Published')
                    ->boolean(),

                IconColumn::make('featured')
                    ->label('Featured')
                    ->boolean(),

                IconColumn::make('is_most_booked')
                    ->label('Most Booked')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                TernaryFilter::make('published')
                    ->label('Published'),

                TernaryFilter::make('featured')
                    ->label('Featured'),

                TernaryFilter::make('is_most_booked')
                    ->label('Most Booked'),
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
