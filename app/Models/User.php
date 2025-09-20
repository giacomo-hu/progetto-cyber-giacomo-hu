<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * Solo i campi modificabili dal form utente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    /**
     * Relazione con gli articoli scritti dall'utente.
     */
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Metodi helper per i ruoli.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    public function isRevisor(): bool
    {
        return $this->is_revisor;
    }

    public function isWriter(): bool
    {
        return $this->is_writer;
    }
}
