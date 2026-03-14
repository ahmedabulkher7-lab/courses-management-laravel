@extends('master')
@section('title')
صفحة الكورسات
@endsection
@section('content')
<div class="col-12" style="background-color: #ffffff; border-radius: 10px; padding: 15px;">
    <div class="card" >
        <div class="card-header" >
            <h3 class="card-title" style="text-align: center  ; float: none;">قائمة الكورسات
                <a style="color: #ffffff; background-color: #2ec1fc;" href= "{{ route('course.create') }}" class="btn btn-sm btn-success">اضافة كورس جديد</a>
            </h3>
        @if (session('success'))
            <div class="alert alert-primary" role="alert" style="text-align: center;">
                {{ session('success') }}
            </div>
            
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert" style="text-align: center;">
                {{ session('error') }}
            </div>
            
        @endif

        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
            @if (@isset($data)and !empty($data)and count($data)>0)
            <table id="example2" class="table table-bordered table-hover">
             
                <thead>
                    <tr>
                        <th>اسم الكورس</th>
                        <th>حالة التفعيل </th>
                        <th>تاريخ الاضافه</th>
                        <th>تاريخ التحديث</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                       @foreach ($data as $info )
                    
                    <tr>
                        <td>{{ $info->name }}</td>
                        <td>   @if ($info->active==1) مفعل @else غير مفعل @endif   </td>
                        <td> {{ $info->created_at  }}</td>
                        <td> {{ $info->updated_at  }}</td>
                        <td> <a href="{{ route('course.edit', $info->id) }} " class="btn btn-sm btn-primary">تعديل</a></td>
                        <td>
                            <form action="{{ route('course.destroy', $info->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                    
                </tbody>
            </table>
                @else
                <div class="alert alert-danger">
                    عفوا لا يوجد بيانات لعرضها !!
                @endif

        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
@endsection