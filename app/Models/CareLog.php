<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['animal_id', 'user_id', 'activity', 'note', 'logged_at'])]
class CareLog extends Model
{
    public const ACTIVITIES = ['walk', 'feeding', 'play', 'grooming'];

    protected function casts(): array
    {
        return ['logged_at' => 'datetime'];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
