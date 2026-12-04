<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['event_date' => 'datetime'];
    }

public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'owner_id', 'id');
}

public function category(): BelongsTo
{
    return $this->belongsTo(Category::class, 'category_id', 'id');
}

public function tickets(): HasMany
{
    return $this->hasMany(Ticket::class, 'event_id', 'id');
}

}
