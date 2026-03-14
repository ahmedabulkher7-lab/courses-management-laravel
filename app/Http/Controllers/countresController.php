<?php

namespace App\Http\Controllers;

use App\Http\Requests\create_countres_request;
use App\Http\Requests\update_countres_request;
use Illuminate\Http\Request;
use App\Models\Countres;
class countresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data =Countres::all();
        return view('countres',['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create_countres');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(create_countres_request $request)
    {
         $data_to_insert = [
            'name'=>$request->name,
            'created_at'=>date('Y-m-d H:i:s'),
            ];
            Countres::create($data_to_insert);
            return redirect()->route('countres.index');
            }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
                        $data=Countres::find($id);
                return view ('update_countre', ['data'=>$data]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(update_countres_request $request, string $id)
    {
           $data_to_update['name']= $request->name;
                Countres::where('id','=',$id)->update($data_to_update);
                 return redirect()->route('countres.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Countres::destroy($id);
        return redirect()->route('countres.index');
    }
}
