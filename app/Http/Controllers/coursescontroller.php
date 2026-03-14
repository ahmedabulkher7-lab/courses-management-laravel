<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
 use App\Http\Requests\create_courses;
use App\Models\courses;

class courseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()

    {
        $data
         = Course::all();

        return view('courses.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(create_courses $request)
    {
        
    $data_to_insert = [
        'name' => $request->name,
        'active' => $request->active,
 
    ];
    Course::create($data_to_insert);
    return redirect()->route('course.index')->with('success', 'تم إضافة الدورة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id )
    {
           $data= Course::find($id);
           if(empty($data)){    
            return redirect()->route('course.index')->with('error', 'الدورة غير موجودة');
           }
           return view('courses.edit',['data'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(create_courses $request ,$id )
    {
        $data_to_update=[
        'name' => $request->name,
        'active' => $request->active,
        ];

        Course::where('id','=',$id)->update($data_to_update);
        return redirect()->route('course.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Course::destroy($id);
        return redirect()->route('course.index') ->with('success', 'تم حذف الدورة بنجاح');
    }


    
}
