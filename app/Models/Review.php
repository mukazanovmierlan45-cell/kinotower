<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    const UPDATED_AT = null;

    protected $fillable = ['film_id', 'user_id', 'message', 'is_approved'];

    protected $attributes = ['is_approved' => 0];

    protected function casts(): array
    {
        return [
            'is_approved' => 'integer',
            'created_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function film(): BelongsTo
    {
        // Отзыв к удалённому фильму всё равно показываем в истории пользователя.
        return $this->belongsTo(Film::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
