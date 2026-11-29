<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class Profile extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.profile';

    public ?array $data = [];

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,

            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile Information')
                    ->description('Update your account information.')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                    ]),

                Section::make('Change Password')
                    ->description(
                        'Leave these fields blank if you do not want to change your password.'
                    )
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Current Password')
                            ->password()
                            ->revealable(),

                        TextInput::make('password')
                            ->label('New Password')
                            ->password()
                            ->revealable()
                            ->minLength(8),

                        TextInput::make('password_confirmation')
                            ->label('Confirm New Password')
                            ->password()
                            ->revealable(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $rules = [
            'data.name' => [
                'required',
                'string',
                'max:255',
            ],

            'data.email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ];

        
        $emailChanged = $user->email !== $this->data['email'];

        $passwordChanged = filled($this->data['password'] ?? null);

        if ($emailChanged || $passwordChanged) {
            $rules['data.current_password'] = [
                'required',
                'current_password',
            ];

            $rules['data.password'] = [
                'required',
                'string',
                'min:8',
                'confirmed',
            ];
        }

        $this->validate($rules);

        $user->name = $this->data['name'];
        $user->email = $this->data['email'];

        if (filled($this->data['password'] ?? null)) {
            $user->password = $this->data['password'];
        }

        $user->save();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,

            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $this->dispatch('refresh-topbar');

        Notification::make()
            ->success()
            ->title('Profile updated')
            ->body('Your profile information has been updated successfully.')
            ->send();
    }
}
