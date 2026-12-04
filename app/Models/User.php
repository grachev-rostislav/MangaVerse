<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'nickname', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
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

    public function mangaCatalogs()
    {
        return $this->hasMany(MangaCatalog::class, 'userId');
    }

    public function quoteCatalogs()
    {
        return $this->hasMany(QuoteCatalog::class, 'userId');
    }

    public function createDefaultCatalogs(): void
    {
        $this->mangaCatalogs()->create(['catalogName' => 'Любимое']);
        $this->quoteCatalogs()->create(['catalogName' => 'Любимое']);
    }
}
