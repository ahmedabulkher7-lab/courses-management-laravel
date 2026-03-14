@extends('master')
@section('title')
 الرئيسية

@endsection

@section('title_page')
<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">الصفحة الرئيسية</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
              <li class="breadcrumb-item active">الصفحة الرئيسية</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
@endsection

@section('content')
<div style="background-image: url('{{ asset('admin/الصورة المستخدمة كخلفية بالرئيسية لاحقا.jpg') }}'); background-size: cover; height:890px; width: 100%; margin: 0 auto; " >
</div>
@endsection