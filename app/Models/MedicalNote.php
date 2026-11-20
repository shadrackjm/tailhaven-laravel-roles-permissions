<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['animal_id', 'user_id', 'type', 'notes', 'noted_on'])]
class MedicalNote extends Model
{
    public const TYPES = ['vaccination', 'check-up', 'treatment'];

    protected function casts(): array
    {
        return ['noted_on' => 'date'];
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
