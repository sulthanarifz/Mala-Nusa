<?php

namespace App\Filament\Resources\Experiences\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'schedules';

    public function form(Schema $schema): Schema
    {
        return 
        $schema
            ->components([
                TextInput::make('title')
                    ->label('Schedule Title')
                    ->placeholder('Morning / Afternoon / Full Day')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->required()
                    ->numeric()
                    ->default(0),

                Repeater::make('days')
                    ->relationship()
                    ->orderColumn('sort_order')
                    ->label('Days')
                    ->columns(3)
                    ->schema([
                        TextInput::make('day_number')
                            ->label('Day')
                            ->numeric()
                            ->default(1)
                            ->required()
                            ->columnSpan(1),

                        TextInput::make('title')
                            ->label('Day Title')
                            ->placeholder('Morning & Departure')
                            ->columnSpan(2),

                        Repeater::make('itineraries')
                            ->relationship()
                            ->label('Itinerary')
                            ->schema([
                                TextInput::make('time')
                                    ->label('Time')
                                    ->placeholder('09:00')
                                    ->columnSpan(1),

                                TextInput::make('title')
                                    ->label('Activity')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(3),

                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                
                            ])
                            ->columns(4)
                            ->orderColumn('sort_order')
                            ->addActionLabel('Add Activity')
                            ->reorderable()
                            ->collapsible()
                            ->columnSpanFull()
                    ])
                    ->defaultItems(1)
                    ->addActionLabel('Add Day')
                    ->reorderable()
                    ->collapsible()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Schedule')
                    ->searchable(),

                TextColumn::make('description')
                    ->limit(50),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),

                // TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
