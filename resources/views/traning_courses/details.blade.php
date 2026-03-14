@extends('master')


@section('title')
اضافة كورس جديد
@endsection
@section('content')
<div class="col-md-12">
    <div class="card-body">
        <table id="example2" class="table table-bordered table-hover">

            <tr>
                <td>اسم الدوره</td>
                <td>{{ $data['course_name'] }}</td>
            </tr>
            <tr>
                <td>سعر الدوره</td>
                <td>{{ $dataTraning['price']*1 }}</td>
            </tr>
            <tr>
                <td>تاريخ البدء </td>
                <td>{{ $dataTraning['start_date'] }}</td>
            </tr>
            <tr>
                <td>تاريخ الانتهاء</td>
                <td>{{ $dataTraning['end_date'] }}</td>
            </tr>
            <tr>
                <td>عدد المشاركين</td>
                <td>{{ $data['studentCount'] }}</td>
            </tr>
            
            <tr aria-colspan="2" class=""><td><a href="{{ route('AddStudentsToTraningCourses', $dataTraning['id']) }}">اضافة مشاركين</a></td></tr>
        </table>

    </div>
</div>


@endsection