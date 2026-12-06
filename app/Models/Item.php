<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'rooms';

    protected $fillable = ['title', 'kind', 'description', 'price'];
}
