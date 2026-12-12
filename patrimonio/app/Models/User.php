<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    public const ROLE_SUPER_ADMIN = 'superadmin';

    public const ROLE_ADMIN = 'admin';

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function initials()
    {
        $parts = explode(' ', trim($this->name));

        return strtoupper(
            substr($parts[0], 0, 1) .
            substr(end($parts), 0, 1)
        );
    }

    public function isSuperAdmin(): bool
    {
        if ($this->hasRole(self::ROLE_SUPER_ADMIN)) {
            return true;
        }

        return $this->roles()
            ->whereRaw('LOWER(name) = ?', [self::ROLE_SUPER_ADMIN])
            ->exists();
    }

    public function isAdministrator(): bool
    {
        if ($this->isSuperAdmin() || $this->hasRole(self::ROLE_ADMIN)) {
            return true;
        }

        return $this->roles()
            ->whereRaw('LOWER(name) = ?', [self::ROLE_ADMIN])
            ->exists();
    }
}
