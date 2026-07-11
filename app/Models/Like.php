<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'likeable_type', 'likeable_id'])]
class Like extends Model
{
    /**
     * The likes table only has a created_at column.
     */
    public const UPDATED_AT = null;

    public function likeable()
    {
        return $this->morphTo();
    }
}
