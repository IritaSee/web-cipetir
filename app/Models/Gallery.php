<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'caption', 'media_url', 'album_category'])]
class Gallery extends Model
{
}
