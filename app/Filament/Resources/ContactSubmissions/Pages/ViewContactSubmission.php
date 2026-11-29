<?php

namespace App\Filament\Resources\ContactSubmissions\Pages;

use App\Filament\Resources\ContactSubmissions\ContactSubmissionResource;
use App\Models\ContactSubmission;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewContactSubmission extends ViewRecord
{
    protected static string $resource = ContactSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('changeStatus')
            ->label('Change Status')
            ->icon('heroicon-o-arrow-path')
            ->schema([
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'new' => 'New',
                        'read' => 'Read',
                        'replied' => 'Replied',
                    ])
                    ->required()
                    ->native(false),
            ])
            ->fillForm(fn ($record): array => [
                'status' => $record->status,
            ])
            ->action(function (array $data, $record): void {
                $record->update([
                    'status' => $data['status'],
                ]);

                $this->refreshFormData([
                    'status',
                ]);

                Notification::make()
                    ->title('Status updated')
                    ->success()
                    ->send();
            }),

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
        ];
    }
}
