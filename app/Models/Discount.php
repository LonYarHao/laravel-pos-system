<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
   //fillable
    protected $fillable=['product_id','rate'];
}
