<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['animal_id', 'applicant_name', 'email', 'phone', 'home_type', 'has_other_pets', 'message', 'status', 'reviewed_by'])]
class AdoptionApplication extends Model
{
    public const STATUSES = ['new', 'reviewing', 'approved', 'rejected'];

    protected function casts(): array
    {
        return ['has_other_pets' => 'boolean'];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
