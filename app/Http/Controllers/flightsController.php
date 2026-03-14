<?php

namespace App\Http\Controllers;
use App\Models\Flight;
use FFI;
use Illuminate\Http\Request;
use App\Http\Requests\create_flight_request;
use App\Http\Requests\update_flight_request;
use Illuminate\Support\Facades\DB;

class flightsController extends Controller
{
    public function index(){
        $data =Flight::withTrashed()->with('destination')->with('bookings')->orderBy ('id','asc')->get();
        if(!@empty($data)){
foreach($data as $flight){
    $booking =$flight->bookings;
    if(count($booking) >0){
    foreach($booking as $book){
    echo $book->passenger_name . "<br>";
    echo $book->flight->name . "<br>";
    }
}
}
        return view ('flights', ['data'=> $data]);  
    }
    }
    public function create(){
        return view ('create_flight');

    }
    public function add_flight(create_flight_request $request){
   
        $data_to_insert = [
            'name'=>$request->name,
            'created_at'=>date('Y-m-d H:i:s'),
            ];
            Flight::create($data_to_insert);
            return redirect()->route('flights');
            }
            
            public function update_flight($id){
                $data=Flight::find($id);
                return view ('update_flight', ['data'=>$data]);
        
            }
            public function save_u_flight($id, update_flight_request $request){
                // Logic to save updated flight information
                // $data_to_update = Flight::find($id);
                // $data_to_update->name = $request->name;
                // $data_to_update->save();
                $data_to_update['name']= $request->name;
                Flight::where('id','=',$id)->update($data_to_update);
                 return redirect()->route('flights');
                }
                public function delete_flight($id){
                    // Flight::destroy($id);
                    $flight = Flight::where('id','=',$id)->forceDelete();
                    return redirect()->route('flights');

                }
                public function soft_delete($id){
                       $flight = Flight::where('id','=',$id)->delete();
                    return redirect()->route('flights');
                }
                public function restore_flight($id){
                    $flight = Flight::withTrashed()->where('id','=',$id)->restore();
                    return redirect()->route('flights');
                }

                public function deleted_flights(){
                    $data =Flight::onlyTrashed()->get();
                    return view ('deleted_flights', ['data'=> $data]);
                }
}
 