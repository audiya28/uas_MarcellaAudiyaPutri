<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'avatar',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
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
        ];
    }

    /**
     * URL foto profil user (dari storage atau file statis admin-profile).
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }

        return static::staticProfilePhotoUrl();
    }

    /**
     * URL foto profil yang ditampilkan pada halaman login admin.
     */
    public static function loginProfilePhotoUrl(): ?string
    {
        $userWithAvatar = static::whereNotNull('avatar')->first();

        if ($userWithAvatar && $userWithAvatar->avatar && Storage::disk('public')->exists($userWithAvatar->avatar)) {
            return asset('storage/' . $userWithAvatar->avatar);
        }

        return static::staticProfilePhotoUrl();
    }

    /**
     * Cek apakah tersedia file foto statis di public/assets/images/admin-profile.*.
     */
    public static function staticProfilePhotoUrl(): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $relative = "assets/images/admin-profile.{$ext}";
            if (file_exists(public_path($relative))) {
                return asset($relative);
            }
        }

        return null;
    }
}
