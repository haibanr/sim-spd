<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'is_active'])]
class Division extends Model
{
    public function firstChoiceRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'division_first_id');
    }

    public function secondChoiceRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'division_second_id');
    }
}
