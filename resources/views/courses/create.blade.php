@extends('master')


@section('title')
اضافة كورس جديد
@endsection
@section('content')
<div class="col-md-12">
    <div class="card-body">
        <form role="form" style="margin: 0 auto;width:80%" action="{{ route('course.store') }}" method="post">
            @csrf
            <div class="form-group">
                <label for="courseName">اسم الكورس</label>
                <input autofocus type="text" class="form-control" id="courseName" name="name" value="{{ old('name') }}">
                
                
                @error('name')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
               <br> <label for="active">الحالة</label>
                <select name="active" id="active" class="form-control">
                    <option value=""> اختار الحاله</option>
                    <option value="1" @if (old('active') == '1') selected @endif
                        
                 >مفعل</option>
                    <option value="0" @if (old('active') == '0' and old('active') != '' ) selected @endif
                        
                    >غير مفعل</option>
                </select>
                @error('active')
                    <span style="color:red;">
                      {{ $message }}
                    </span>
                @enderror
                
            </div>

            <!-- /.card-body -->

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>

</div>
@endsection