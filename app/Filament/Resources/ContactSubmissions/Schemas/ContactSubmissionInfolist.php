<?php

namespace App\Filament\Resources\ContactSubmissions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactSubmissionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact Information')
                    ->schema([
                        TextEntry::make('first_name')
                            ->label('Name')
                            ->state(fn ($record) =>
                                "{$record->first_name} {$record->last_name}"
                            ),

                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable(),

                        TextEntry::make('subject')
                            ->label('Topic')
                            ->placeholder('-'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => ucfirst($state))
                            ->color(fn (string $state): string => match ($state) {
                                'new' => 'danger',
                                'read' => 'warning',
                                'replied' => 'success',
                                default => 'gray'
                            }),
                        
                        TextEntry::make('created_at')
                            ->label('Received At')
                            ->dateTime('d M Y, H:i'),
                    ])
                    ->columns(2),
                
                Section::make('Message')
                    ->schema([
                        TextEntry::make('message')
                            ->label('')
                            ->prose()
                            ->columnSpanFull()
                    ])
            ]);
    }
}
