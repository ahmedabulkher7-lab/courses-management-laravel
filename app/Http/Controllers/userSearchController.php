<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\users;
use Illuminate\Routing\Controller;

class userSearchController extends Controller
{
public function search(Request $request)
{
    if ($request->ajax()) {

        $name = $request->name;
        $active = $request->active;

        $query = users::query();

        if (!empty($name)) {
            $query->where('name', 'like', '%' . $name . '%');
        }

        if ($active=="all"){
            $feald1='id';
            $opr1='>';
            $val1='0';
             

        }else{
                      $feald2='';
            $opr2='=';
            $val2=$active; 
        }

           $data = users::where($feald1, $opr1, $val1)->where($feald2, $opr2, $val2)->paginate(1);

        return view('users.ajax_students_request', compact('data'))->render();
    }
}
}