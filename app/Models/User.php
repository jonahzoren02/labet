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


class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = ['name', 'email', 'password', 'seller_id'];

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
        // --------------------------------------------------------------
        // Aquí decides quién puede entrar al panel.
        // Ejemplo 1 – solo usuarios con email del dominio corporativo:
        // return str_ends_with($this->email, '@yourdomain.com') && $this->hasVerifiedEmail();
        // Ejemplo 2 – usando Spatie roles:
        // return $this->hasRole('admin');
        // Ejemplo 3 – acceso total (desarrollo / testing):
        return true;
    }


    /**
     * Vendedor asignado al usuario del sistema.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
