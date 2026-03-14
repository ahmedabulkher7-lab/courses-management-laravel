@extends('master')


@section('title')
اضافة مشاركين للدورة
@endsection
@section('content')
<div class="col-md-12">
    <div class="card-body">
        <form role="form" style="margin: 0 auto;width:80%"
            action="{{ route('DoAddStudentsToTraningCourses', $dataTraning['id']) }}" method="post">
            @csrf
            <div class="form-group">
                <label for="userName">اسم المشارك</label>
                <select name="user_id" id="" class="form-control">
                    <option value="">اختار المشارك</option>
                    @if (!empty($users))
                    @foreach ($users as $user )
                    <option value="{{ $user->id }}" @if (old('user_id')==$user->id) selected

                        @endif>{{ $user->name }}</option>
                    @endforeach
                    @endif
                    <option value=""> </option>
                </select>

                @error('user_id')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
                <br>
                
  
                
                <label for="userImg">تاريخ تسجيله في الدوره</label>
                <input autofocus type="date" class="form-control" id="userImg" name="enrollment_date" value="{{ old('enrollment_date') }}">
                @error('enrollment_date')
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