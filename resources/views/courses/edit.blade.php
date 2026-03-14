@extends('master')


@section('title')
تعديل الكورس
@endsection
@section('content')
<div class="col-md-12">
    <div class="card-body">
        <form role="form" style="margin: 0 auto;width:80%" action="{{ route('course.update',$data['id']) }}" method="post">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="courseName">اسم الكورس</label>
                <input autofocus type="text" class="form-control" id="courseName" name="name"value="{{ $data['name'] }}">
                
                
                @error('name')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
               <br> <label for="active">الحالة</label>
                <select name="active" id="active" class="form-control">
       <option value="1" {{ old('active', $data->active) == 1 ? 'selected' : '' }}>مفعل</option>
<option value="0" {{ old('active', $data->active) == 0 ? 'selected' : '' }}>غير مفعل</option>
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