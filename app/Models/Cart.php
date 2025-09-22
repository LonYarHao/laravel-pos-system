<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //fillable
    protected $fillable=['user_id','product_id','qty'];
}
