<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class traning_courses_enrollment extends Model
{
    protected $fillable = ['traning_courseID', 'sudentID', 'enrollment_date'];
}
