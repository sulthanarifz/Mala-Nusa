<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactSubmissions\ContactSubmissionResource;
use App\Models\ContactSubmission;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestContactSubmissions extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->heading('Latest Contact Submissions')

            ->query(
                ContactSubmission::query()
                    ->latest()
            )

            ->columns([
                TextColumn::make('first_name')
                    ->label('Name')
                    ->formatStateUsing(
                        fn (ContactSubmission $record): string =>
                            trim($record->first_name . ' ' . $record->last_name)
                    ),

                TextColumn::make('email')
                    ->label('Email'),

                TextColumn::make('subject')
                    ->label('Subject')
                    ->formatStateUsing(
                        fn (ContactSubmission $record): string =>
                            $record->subject === 'other' && $record->custom_subject
                                ? $record->custom_subject
                                : $record->subject
                    )
                    ->limit(30),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn (string $state): string => ucfirst($state)
                    )
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'read' => 'info',
                        'resolved' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->sortable(),
            ])

            ->defaultSort('created_at', 'desc')

            ->recordActions([
                ViewAction::make()
                    ->url(
                        fn (ContactSubmission $record): string =>
                            ContactSubmissionResource::getUrl('view', [
                                'record' => $record,
                            ])
                    ),
                Action::make('reply')
                    ->label('Reply')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('primary')
                    ->url(function (ContactSubmission $record): string {
                        // $subject = $record->subject === 'other' && $record->custom_subject
                        // ? $record->custom_subject
                        // : $record->subject;

                        // return 'mailto:' . $record->email
                        //     . '?subject=' . rawurlencode('Re: ' . $subject);
                        $subject = $record->subject === 'other' && $record->custom_subject
                            ? $record->custom_subject
                            : $record->subject;

                        $name = trim($record->first_name . ' ' . $record->last_name);

                        return 'mailto:' . $record->email
                            . '?subject=' . rawurlencode('Re: ' . $subject)
                            . '&body=' . rawurlencode("Hi {$name},\n\n");
                    }),
            ])

            ->paginated([5])
            ->defaultPaginationPageOption(5);
    }

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 2;
}
