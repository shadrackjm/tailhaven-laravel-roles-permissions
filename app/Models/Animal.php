<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'species', 'breed', 'sex', 'age_months', 'status', 'intake_date', 'story'])]
class Animal extends Model
{
    public const STATUSES = ['intake', 'available', 'on-hold', 'fostered', 'adopted'];

    public const SPECIES = ['dog', 'cat', 'rabbit'];

    protected function casts(): array
    {
        return ['intake_date' => 'date'];
    }

    public function medicalNotes(): HasMany
    {
        return $this->hasMany(MedicalNote::class)->latest('noted_on');
    }

    public function careLogs(): HasMany
    {
        return $this->hasMany(CareLog::class)->latest('logged_at');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(AdoptionApplication::class)->latest();
    }

    // "2 years" or "5 months", for the screens.
    public function age(): string
    {
        return $this->age_months >= 12
            ? trans_choice(':count year|:count years', intdiv($this->age_months, 12))
            : trans_choice(':count month|:count months', $this->age_months);
    }
}
