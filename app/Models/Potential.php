<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['sector', 'title', 'price_label', 'description', 'owner_or_manager', 'contact_phone', 'location_address', 'thumbnail_url', 'is_featured'])]
class Potential extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }
}
