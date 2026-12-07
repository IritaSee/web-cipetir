<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['finance_id', 'title', 'amount', 'progress_pct', 'photo_url', 'info'])]
class Justification extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'progress_pct' => 'integer',
        ];
    }

    public function finance(): BelongsTo
    {
        return $this->belongsTo(Finance::class);
    }
}
