<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    // Fields that can be filled using create() and update()
    protected $fillable = ['name', 'price', 'stock'];
}
