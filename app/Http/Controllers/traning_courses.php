<?php

namespace App\Http\Controllers;

use App\Models\courses;
use App\Models\traning_course;

use Illuminate\Http\Request;

class traning_courses extends Controller
{
        protected string $viewFolder = 'traning_courses.';
    protected string $routeName  = 'traning_courses.';
protected string $model =traning_course::class;
      public function index()
    {
        $data = $this->model::all();
                if(!empty($data)){
            foreach($data as $info){
                $info->course_name = courses::where('id',$info->course_id)->value('name');
            }
        }

        return view($this->viewFolder . 'index', compact('data'));
    }

    public function create()
    {
            $courses = courses::all();
        return view($this->viewFolder . 'create', compact('courses')  );
    }

    public function store(Request $request)
    {       
        $traning_course = new traning_course();
        $traning_course->course_id = $request->course_id;
        $traning_course->price = $request->price;
        $traning_course->start_date = $request->start_date;
        $traning_course->end_date = $request->end_date;
        $traning_course->notes = $request->notes;
        $traning_course->save();

        return redirect()->route($this->routeName . 'index')
                         ->with('success', 'تم إضافة الدورة التدريبية بنجاح');
    }

    public function edit($id)
    {
        $data =  $this->model::find($id);


        $courses = courses::all();
        return view($this->viewFolder . 'edit', compact('data', 'courses')  );
    }

        public function update(Request $request, $id)
        {
            $traningData = $this->model::find($id);
        $traningData->course_id = $request->course_id;
        $traningData->price = $request->price;
        $traningData->start_date = $request->start_date;
        $traningData->end_date = $request->end_date;
        $traningData->notes = $request->notes;
        $traningData->save();    



            return redirect()->route($this->routeName . 'index')
                            ;
        }

    public function destroy($id)
    {
         $this->model::destroy($id);

        return redirect()->route($this->routeName . 'index')
                        ;
    }
    public function details($id)
    {
        $data = $this->model::find($id);
        return view( 'traning_courses.details', compact('data'));
    }
    }

    