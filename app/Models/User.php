<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'student_number',
        'class_name',
        'phone',
        'address',
        'profile_photo_path',
        'role',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStudent(): bool
    {
        return $this->role === 'siswa';
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path ? asset($this->profile_photo_path) : null;
    }

    public function getProfileInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'US';
    }

    public function storeProfilePhoto(UploadedFile $photo): void
    {
        $directory = public_path('profile-photos');
        File::ensureDirectoryExists($directory);

        $extension = $photo->getClientOriginalExtension() ?: $photo->extension() ?: 'jpg';
        $filename = Str::uuid().'.'.$extension;
        $photo->move($directory, $filename);

        $oldPath = $this->profile_photo_path;

        $this->forceFill([
            'profile_photo_path' => 'profile-photos/'.$filename,
        ])->save();

        if ($oldPath && File::exists(public_path($oldPath))) {
            File::delete(public_path($oldPath));
        }
    }

    public function deleteProfilePhoto(): void
    {
        if ($this->profile_photo_path && File::exists(public_path($this->profile_photo_path))) {
            File::delete(public_path($this->profile_photo_path));
        }
    }
}
