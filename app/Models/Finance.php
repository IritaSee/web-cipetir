<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['year', 'type', 'start_bal', 'income', 'expense'])]
class Finance extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'start_bal' => 'integer',
            'income' => 'integer',
            'expense' => 'integer',
        ];
    }

    public function justifications(): HasMany
    {
        return $this->hasMany(Justification::class);
    }
}
