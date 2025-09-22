<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //fillable
    protected $fillable=['name','price','description','category_id','stock','image'];
}
