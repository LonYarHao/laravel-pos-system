<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //fillable
    protected $fillable=['account_number','account_name','type'];
}
