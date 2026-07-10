<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['post_id', 'user_id', 'parent_id', 'content', 'likes_count'])]
class Comment extends Model
{
    //
}
