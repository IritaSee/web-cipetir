<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['address', 'phone', 'whatsapp', 'mail', 'socials', 'work_hours'])]
class Info extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'socials' => 'array',
            'work_hours' => 'array',
        ];
    }
}
