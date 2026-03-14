@extends('master')


@section('title')
اضافة كورس جديد
@endsection
@section('content')
<div class="col-md-12">
    <div class="card-body">
        <form role="form" style="margin: 0 auto;width:80%"
            action="{{ route('traning_courses.update', $data['id']) }}" method="post">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="userName">اسم الدورة</label>
                <select name="course_id" id="" class="form-control">
                    <option value="">اختار الدورة</option>
                    @if (!empty($courses))
                    @foreach ($courses as $course )
                    <option value="{{ $course->id }}" @if (old('course_id')==$course->id) selected

                        @endif>{{ $course->name }}</option>
                    @endforeach
                    @endif
                    <option value=""> </option>
                </select>

                @error('course_id')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
                <br>
                
            
                <label for="Price">سعر الدورة</label>
                <input autofocus type="text" class="form-control" id="Price" name="price" oninput="this.value=this.value.replace(/[^0-9.]/g, '')" value="{{ old('price', $data['price']) }}">
                @error('price')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
                <br>
                <label for="userImg">تاريخ البدء</label>
                <input autofocus type="date" class="form-control" id="userImg" name="start_date" value="{{ old('start_date', $data['start_date']) }}">
                @error('start_date')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
                <br>
                <label for="userImg">تاريخ الانتهاء</label>
                <input autofocus type="date" class="form-control" id="userImg" name="end_date" value="{{ old('end_date', $data['end_date']) }}">
                @error('end_date')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
                <br>

                <label for="userImg">ملحوظات</label>
                <input  type="text" class="form-control" id="notes" name="notes" value="{{ old('notes', $data['notes']) }}">



            </div>

            <!-- /.card-body -->

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>

</div>
@endsection