<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostTagPivot extends Model
{
     use HasFactory;

    protected $table = 'posts_tags_pivot';

    protected $fillable = ['blog_id','tag_id'];
}
