<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['donor_name', 'email', 'amount', 'method', 'received_on'])]
class Donation extends Model
{
    public const METHODS = ['card', 'cash', 'bank transfer'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'received_on' => 'date'];
    }
}
