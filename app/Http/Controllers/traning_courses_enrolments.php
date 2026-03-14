<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\courses; 
use App\Models\traning_course;
use App\Models\users;
use App\Models\traning_courses_enrollment;

class traning_courses_enrolments extends Controller
{
    public function details($id)
    {
        $dataTraning = traning_course::find($id);
        if(empty($dataTraning)){
            return redirect()->back()->with('error', 'لا يوجد بيانات لهذا التدريب');
        }

        $data['course_name'] = courses::where('id',$dataTraning['course_id'])->value('name');
        $data['studentCount'] = traning_courses_enrollment::where('traning_courseID',$id)->count();
        return view( 'traning_courses.details', [
            'data'=> $data,
            'dataTraning' => $dataTraning
        ]);
    }
        public function AddStudentsToTraningCourses($id)
    {
            $dataTraning = traning_course::find($id);
            if(empty($dataTraning)) {
                return redirect()->back()->with('error', 'لا يوجد بيانات لهذا التدريب');
            }
           
            $users = users::select('id', 'name')->where('active', 1)->get();
        return view('traning_courses.AddStudentsToTraningCourses', compact('users', 'dataTraning')  );
    }
        public function DoAddStudentsToTraningCourses(Request $request, $id)
    {
            $dataTraning = traning_course::find($id);
                    if(empty($dataTraning)) {
                return redirect()->back()->with('error', 'لا يوجد بيانات لهذا التدريب');
            }
            $studentCount = traning_courses_enrollment::where('traning_courseID', $id)->where('sudentID', $id)->count();
            if ($studentCount >0){
                return redirect()->route('AddStudentsToTraningCourses', $id)->with('error', 'هذا المشارك مسجل بالفعل في هذه الدورة');
            }
            $data_To_Ensert
            = [
                'traning_courseID' => $id,
                'sudentID' => $request->user_id,
                'enrollment_date' => $request->enrollment_date,
            ];
            traning_courses_enrollment::create($data_To_Ensert);
             return redirect()->route('details  ', $id)->with('success', 'تم تسجيل المشارك في الدورة بنجاح');
    }
}
