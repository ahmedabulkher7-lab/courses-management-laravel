<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Countres extends Model
{
    protected $table = 'countres';
    protected $fillable = ['name', 'created_at'];
}
