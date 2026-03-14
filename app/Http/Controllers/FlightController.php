<?php

namespace App\Http\Controllers;
use App\Models\Flight;

use Illuminate\Http\Request;

class flightsController extends Controller
{
    public function index(){
        $data =Flight::all();
        return view ('flights', ['data'=> $data]);
    }
}
