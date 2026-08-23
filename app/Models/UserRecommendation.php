<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRecommendation extends Model
{
    protected $table = 'user_recommendations';

    protected $fillable = [
        'user_id',
        'book_id',
        'score',
        'rank',
        'rating_version',
    ];

    protected $casts = [
        'score' => 'float',
        'rank' => 'integer',
        'rating_version' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}