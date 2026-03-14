<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
 use App\Http\Requests\create_courses;
use App\Models\courses;
 use App\Traits\Gt;


class CourseController extends Controller
{
    use Gt;
    protected string $viewFolder = 'courses.';
    protected string $routeName  = 'course.';

    public function index()
    {
        $data = Course::all();
        return view($this->viewFolder . 'index', compact('data'));
    }

    public function create()
    {
        $this->a();
        return view($this->viewFolder . 'create');
    }

    public function store(create_courses $request)
    {
        Course::create([
            'name' => $request->name,
            'active' => $request->active,
        ]);

        return redirect()->route($this->routeName . 'index')
                         ->with('success', 'تم إضافة الدورة بنجاح');
    }

    public function edit($id)
    {
        $data = Course::find($id);

        if (!$data) {
            return redirect()->route($this->routeName . 'index')
                             ->with('error', 'الدورة غير موجودة');
        }

        return view($this->viewFolder . 'edit', compact('data'));
    }

    public function update(create_courses $request, $id)
    {
        Course::where('id', $id)->update([
            'name' => $request->name,
            'active' => $request->active,
        ]);

        return redirect()->route($this->routeName . 'index')
                         ->with('success', 'تم تعديل الدورة بنجاح');
    }

    public function destroy($id)
    {
        Course::destroy($id);

        return redirect()->route($this->routeName . 'index')
                         ->with('success', 'تم حذف الدورة بنجاح');
    }
}
    

