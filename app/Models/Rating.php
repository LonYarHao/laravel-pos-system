<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    //fillable
    protected $fillable=['product_id','user_id','message'];
}
