<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\TagFactory;


#[UseFactory(TagFactory::class)]
class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['title'];

    protected $table = 'tags';
}
