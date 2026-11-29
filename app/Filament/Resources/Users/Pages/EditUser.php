<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (DeleteAction $action, User $record) {
                    if (Auth::id() === $record->id) {
                        Notification::make()
                            ->danger()
                            ->title('Unable to delete user')
                            ->body('You cannot delete your own account.')
                            ->send();

                        $action->halt();

                        return;
                    }

                    if (
                        $record->role === 'owner' &&
                        User::where('role', 'owner')->count() <= 1
                    ) {
                        Notification::make()
                            ->danger()
                            ->title('Unable to delete owner')
                            ->body('The last owner account cannot be deleted.')
                            ->send();

                        $action->halt();
                    }
                }),
        ];
    }
}
