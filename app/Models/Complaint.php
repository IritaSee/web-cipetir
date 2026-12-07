<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['ticket_code', 'sender_name', 'sender_phone', 'category', 'subject', 'message', 'attachment_url', 'status', 'admin_response', 'handled_by'])]
class Complaint extends Model
{
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
