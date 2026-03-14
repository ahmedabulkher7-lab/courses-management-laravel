<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class users extends Model
{
use Notifiable;
   protected $table = 'courses_users';
 protected $guarded = [];
 }