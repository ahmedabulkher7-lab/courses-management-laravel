<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;



class Flight extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'flights';
    protected $fillable = ['name', 'created_at'];
    public function scopeDeletedAt($query)
    {
        return $query->whereNotNull('deleted_at');
    }
        public function destination(){

        return $this->hasOne(flight_destination::class);
    }
    public function bookings(){
        return $this->hasMany(flight_booking::class, 'flight_id');
    }
    public function flight(){
        return $this->hasMany(flight::class, );
    }
}
