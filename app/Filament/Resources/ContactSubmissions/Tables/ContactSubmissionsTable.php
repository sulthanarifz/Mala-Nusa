<?php

namespace App\Filament\Resources\ContactSubmissions\Tables;

use App\Models\ContactSubmission;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label('Name')
                    ->formatStateUsing(
                        fn ($record) => "{$record->first_name} {$record->last_name}"
                    )
                    ->searchable([
                        'first_name',
                        'last_name'
                    ]),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('subject')
                    ->label('Topic')
                    ->searchable()
                    ->limit(30),

                TextColumn::make('message')
                    ->label('Message')
                    ->limit(45)
                    ->wrap(),

                SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        'new' => 'New',
                        'read' => 'Read',
                        'replied' => 'Replied'
                    ])
                    ->native(false),

                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'read' => 'Read',
                        'replied' => 'Replied'
                    ])
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('reply')
                    ->label('Reply')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('primary')
                    ->url(function (ContactSubmission $record): string {
                        $subject = $record->subject === 'other' && $record->custom_subject
                        ? $record->custom_subject
                        : $record->subject;

                        return 'mailto:' . $record->email
                            . '?subject=' . rawurlencode('Re: ' . $subject);
                    }),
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
