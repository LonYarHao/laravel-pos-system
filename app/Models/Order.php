<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //fillable
    protected $fillable=['product_id','user_id','count','status','order_code'];
}
