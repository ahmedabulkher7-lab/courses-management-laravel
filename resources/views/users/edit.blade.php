@extends('master')


@section('title')
تعديل بيانات الطالب
@endsection
@section('content')
<div class="col-md-12">
    <div class="card-body">
        <form role="form" enctype="multipart/form-data" style="margin: 0 auto;width:80%" action="{{ route('users.update', $data['id']) }}" method="post">
            @method('PUT ')
          
        @csrf
            <div class="form-group">
                <label for="userName">اسم الطالب</label>
                <input autofocus type="text" class="form-control" id="userName" name="name" value="{{ old('name', $data['name']) }}">
                                
                @error('name')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
   <br>
                
                <label for="userImg">صورة الطالب</label>
                <br>    
                <img src=" {{ asset('uploads/images/'.$data['image']) }}" alt="" width="70" height="70" >
                <input autofocus type="file" class="form-control" id="userImg" name="image" value="{{ old('image', $data['image']) }}">
                                @error('image')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
   <br>
                           <br> <label for="active">الحالة</label>
                <select name="active" id="active" class="form-control">
<option value="1" @if (old('active', $data['active']) == '1') selected @endif>مفعل</option>
<option value="0" @if (old('active', $data['active']) == '0') selected @endif>غير مفعل</option>
                </select>
                @error('active')
                    <span style="color:red;">
                      {{ $message }}
                    </span>
                @enderror

                <label for="usernum">رقم الهاتف</label>
                <input autofocus type="text" class="form-control" id="usernum" name="phone" value="{{ old('phone', $data['phone']) }}">
                
                                @error('phone')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
   <br>
                <label for="useremail">البريد الإلكتروني</label>
                <input autofocus type="text" class="form-control" id="useremail" name="email" value="{{ old('email', $data['email']) }}">
                
                                @error('email')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
   <br>
<label for="usercountry">الدولة</label>

                <select name="country_id" id="" class="form-control">
                    <option value="">اختار الدوله</option>
                    @if (!empty($countries))
                    @foreach ($countries as $countrie )
                    <option value="{{ $countrie->id }}" @if (old('country_id')==$countrie->id) selected

                        @endif>{{ $countrie->name }}</option>
                    @endforeach
                    @endif
                    <option value=""> </option>
                </select>
                                @error('country_id')
                <span style="color:red;">
                    {{ $message }}
                </span> 
                @enderror
   <br>
                <label for="useraddress">العنوان</label>
                <input autofocus type="text" class="form-control" id="useraddress" name="address" value="{{ old('address', $data['address']) }}">
                
                                    @error('address')
                <span style="color:red;">
                    {{ $message }}
                </span>
                @enderror
   <br>
                
            </div>

            <!-- /.card-body -->

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>

</div>
@endsection