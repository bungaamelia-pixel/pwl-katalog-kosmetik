<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cosmetic extends Model
{
    protected $fillable = ['name', 'brand', 'price', 'image'];

    protected $casts = ['price' => 'decimal:2'];
}
