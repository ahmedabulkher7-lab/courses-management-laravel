<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Http\Requests\create_user;
 
 use App\Models\users;
 use App\Models\Countres;
use App\Notifications\CreateStudent;
use App\Traits\Gt;
use Illuminate\Support\Facades\Notification;

use function PHPUnit\Framework\returnSelf;

class userController extends Controller
{
    protected string $viewFolder = 'users.';
    protected string $routeName  = 'users.';
protected string $model =Users::class;
    protected string $request = 'create_user';
    public function index()
    {
        $data = $this->model::paginate(7);
        if(!empty($data)){
            foreach($data as $info){
                $info->countre_name = Countres::where('id',$info->country_id)->value('name');
            }
        }
        return view($this->viewFolder . 'index', compact('data'));
    }

    public function create()
    {
            $countries = Countres::all();
        return view($this->viewFolder . 'create', compact('countries')  );
    }

    public function store(create_user $request)
    {
        $count = $this->model::where('name', $request->name)->count();
        if ($count > 0) {
            return redirect()->route($this->routeName . 'index')
                             ->with('error', 'اسم الطالب موجود بالفعل');
        }

        if($request->hasFile('image')){
            $files=$request->file('image');
            return response()->json([
                'orignal_name'=>$files->getClientOriginalName(),
                'extension'=>$files->getClientOriginalExtension(),
                'size'=>$files->getSize(),
                'path'=>$files->getRealPath(),
                
            ]);
            dd();
        }

         // upload image
         if($request->hasFile('image')){
            $image = $request->image;
            $extension = strtolower($image->getClientOriginalExtension());
$imageName = time().'_'.rand(1,1000).'.'.$extension;    
            $image->move(public_path('uploads/images'), $imageName);
         }
                $this->model::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'country_id' => $request->country_id,
            'address' => $request->address,
            'active' => $request->active,
            'image' => $imageName ?? null,
        ]);

        $users = users::select("id")->get();
        $content = "تم اضافة مستخدم جديد باسم " .$request->name;
        Notification::send($users,new CreateStudent($request->name,$content));

        return redirect()->route($this->routeName . 'index')
                         ->with('success', 'تم إضافة الدورة بنجاح');
    }

    public function edit($id)
    {
        $data =  $this->model::find($id);
            $countries = Countres::all();

        if (!$data) {
            return redirect()->route($this->routeName . 'index')
                             ;
        }

        return view($this->viewFolder . 'edit', compact('data', 'countries'));
    }

        public function update(create_user $request, $id)
        {
            
            // upload image
            if($request->hasFile('image')){
               $image = $request->image;
               $extension = strtolower($image->getClientOriginalExtension());
             $imageName = time().'_'.rand(1,1000).'.'.$extension;    
               $image->move(public_path('uploads/images'), $imageName);
            }
            $this->model::where('id', $id)->update([
                'name' => $request->name,
                'image' => $imageName ?? null,
                'phone' => $request->phone,
                'email' => $request->email,
            'country_id' => $request->country_id,
                'address' => $request->address,
                'active' => $request->active,
            ]);

            return redirect()->route($this->routeName . 'index')
                            ;
        }

    public function destroy($id)
    {
         $this->model::destroy($id);

        return redirect()->route($this->routeName . 'index')
                        ;
    }
}
    