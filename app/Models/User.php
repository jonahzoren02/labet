<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Panel;
use App\Models\Seller;


class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = ['name', 'email', 'password', 'seller_id', 'role'];

    /**
     * Attributes that should be hidden for arrays / JSON.
     *
     * @var array<int,string>
     */
    protected $hidden = ['password', 'remember_token'];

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

    public function canAccessPanel(Panel $panel): bool
    {
        // Allow access only for admin and seller roles.
        return $this->hasRole(['admin', 'seller']);
    }


    /**
     * Vendedor asignado al usuario del sistema.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Check if user has one of the given roles.
     */
    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;
        return in_array($this->role, $roles);
    }

    public function hasAnyRole(string|array ...$roles): bool
    {
        $flat = count($roles) === 1 && is_array($roles[0]) ? $roles[0] : $roles;

        return $this->hasRole($flat);
    }
}
