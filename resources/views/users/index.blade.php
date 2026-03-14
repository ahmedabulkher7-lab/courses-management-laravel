@extends('master')
@section('title')
الطلاب
@endsection
@section('content')
<div class="col-12" style="background-color: #ffffff; border-radius: 10px; padding: 15px;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title" style="text-align: center  ; float: none;"> بيانات الطلاب
                <a style="color: #ffffff; background-color: #2ec1fc;" href="{{ route('users.create') }}"
                    class="btn btn-sm btn-success">{{ __('cont.ADDNEW') }} </a>
                <a href="{{ route('ar') }}">ar</a>
                <a href="{{ route('en') }}">en</a>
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
        <div class="row">
            <div class="col-md-3">
                <label for="active">بحث </label>

                <input type="text" class="form-control" id="searchByName" placeholder="بحث باسم الطالب .....">
            </div>
            <div class="col-md-3">
                <label for="active">بحث بحالة التفعيل </label>
                <select name="Searchactive" id="Searchactive" class="form-control">
                    <option value="">بحث بالكل</option>
                    <option value="1" @if (old('active')=='1' ) selected @endif>مفعل</option>
                    <option value="0" @if (old('active')=='0' and old('active') !='' ) selected @endif>غير مفعل</option>
                </select>
            </div>
        </div>
        <div class="card-body table-responsive p-0">

            <table id="example2" class="table table-bordered table-hover">
                @if (@isset($data)and !empty($data)and count($data)>0)

                <thead>
                    <tr>
                        <th> ID </th>
                        <th>اسم الطالب</th>
                        <th>الصورة</th>
                        <th>حالة التفعيل </th>
                        <th> رقم الهاتف</th>
                        <th> الايميل </th>
                        <th> الدولة </th>
                        <th> العنوان </th>
                        <th>تاريخ الاضافه</th>
                        <th>تاريخ التحديث</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="ajax_response">
                    @foreach ($data as $info )

                    <tr>
                        <td>{{ $info->id }}</td>
                        <td>{{ $info->name }}</td>
                        <td> <img src=" {{ asset('uploads/images/'.$info->image) }}" alt="" width="70" height="70"></td>
                        <td> @if ($info->active==1) مفعل @else غير مفعل @endif </td>
                        <td>{{ $info->phone }}</td>
                        <td> {{ $info->email  }}</td>
                        <td> {{ $info->countre_name  }}</td>
                        <td> {{ $info->address  }}</td>
                        <td> {{ $info->created_at  }}</td>
                        <td> {{ $info->updated_at  }}</td>
                        <td> <a href="{{ route('users.edit', $info->id) }} " class="btn btn-sm btn-primary">تعديل</a>
                        </td>
                        <td>
                            <form action="{{ route('users.destroy', $info->id) }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
            <div class="col-md-12" id="">
                {{ $data->links('pagination::bootstrap-5') }}
            </div>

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

    @section('script')
    <script>
        $(document).ready(function() {
            function makeSearch(url) {
                var name = $("#searchByName").val();
                var Searchactive = $("#Searchactive").val();
                jQuery.ajax({
                    url: url || "{{ route('search') }}",
                    type: "post",
                    dataType: "html",
                    cache: false,
                    data: {
                        "_token": '{{ csrf_token() }}',
                        name: name,
                        active: Searchactive
                    },
                    success: function(data) {
                        $('#ajax_response').html(data);
                    },
                    error: function(reject) {}
                })
            }

            var debounceTimer;
            $(document).on('input', '#searchByName', function(e) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() { makeSearch(); }, 300);
            });

            $(document).on('change', '#Searchactive', function(e) {
                makeSearch();
            });

            $(document).on('click', '#ajax_pagination_in_search a', function(e) {
                e.preventDefault();
                var url = $(this).attr("href");
                makeSearch(url);
            });

        });
    </script>
    @endsection
    