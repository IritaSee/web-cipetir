<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'title', 'group', 'period', 'tugas', 'photo_url', 'above', 'below', 'par'])]
class Structure extends Model
{
    public function aboveStructure(): BelongsTo
    {
        return $this->belongsTo(self::class, 'above');
    }

    public function belowStructure(): BelongsTo
    {
        return $this->belongsTo(self::class, 'below');
    }

    public function parentStructure(): BelongsTo
    {
        return $this->belongsTo(self::class, 'par');
    }
}
