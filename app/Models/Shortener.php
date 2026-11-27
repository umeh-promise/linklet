<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shortener extends Model
{
    protected $fillable = [
        'original_url',
        'code'
    ];
}
