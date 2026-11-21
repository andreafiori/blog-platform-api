<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Database\Factories\PostCategoryFactory;

#[UseFactory(PostCategoryFactory::class)]
class PostCategory extends Model
{
    use HasFactory;

    protected $fillable = ['title'];

    protected $table = 'posts_categories';
}
