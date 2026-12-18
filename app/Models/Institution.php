<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['institution_type', 'institution_name', 'description'])]
class Institution extends Model
{
    public function members(): HasMany
    {
        return $this->hasMany(InstitutionMember::class);
    }
}
