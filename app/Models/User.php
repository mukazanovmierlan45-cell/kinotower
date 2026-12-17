<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    const UPDATED_AT = null;

    protected $fillable = ['fio', 'birthday', 'gender_id', 'email', 'password'];

    protected $hidden = ['password'];

    // В таблице users нет remember_token.
    protected $rememberTokenName = false;

    protected function casts(): array
    {
        return [
            'birthday' => 'date:Y-m-d',
            'gender_id' => 'integer',
            'password' => 'hashed',
            'created_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }
}
