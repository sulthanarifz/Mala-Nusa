<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\Email\Concerns\InteractsWithEmailAuthentication;
use Filament\Auth\MultiFactor\Email\Contracts\HasEmailAuthentication;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\ValidationException;
use Override;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements 
    FilamentUser, 
    MustVerifyEmail, 
    HasEmailAuthentication,
    HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable; 
    use InteractsWithEmailAuthentication;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && in_array($this->role, [
            'owner',
            'admin'
        ]);
    }

    #[Override]
    protected static function booted()
    {
        static::updating(function (User $user) {
            if (
                $user->isDirty('role') &&
                $user->getOriginal('role') === 'owner' &&
                $user->role !== 'owner'
            ) {
                $ownerCount = static::where('role', 'owner')->count();

                if ($ownerCount <= 1) {
                    throw ValidationException::withMessages([
                        'data.role' => 'The last owner cannot be changed to another role.',
                        ]);
                    }
                }
        });

        static::deleting(function (User $user) {
            if (
                $user->role === 'owner' &&
                static::where('role', 'owner')->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'user' => 'The last owner cannot be deleted.',
                ]);
            }
        });
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $names = preg_split('/\s+/', trim($this->name));

        $firstName = $names[0] ?? '';
        $lastName = count($names) > 1
            ? $names[count($names) - 1]
            : '';

        $avatarName = trim($firstName . ' ' . $lastName);

        return 'https://ui-avatars.com/api/?'
            . http_build_query([
                'name' => $avatarName,
                'background' => '546a50',
                'color' => 'ffffff',
                'bold' => true,
                'format' => 'svg',
            ]);
    }
}
