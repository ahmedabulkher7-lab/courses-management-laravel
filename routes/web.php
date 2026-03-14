<?php

use App\Http\Controllers\countresController;
use App\Http\Controllers\courseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\flightsController;
use App\Http\Controllers\traning_courses;
use App\Http\Controllers\userController;
use App\Http\Controllers\traning_courses_enrolments;
use App\Http\Controllers\userSearchController;
use App\Http\Controllers\welcomController;
use App\Models\Flight;
use Illuminate\Http\Request;
use Psr\Http\Message\ServerRequestInterface;



Route::get('hiii', function () {
    return "HI  nIGa";
})->middleware('throttle:limt5');
Route::get('/', function () {
    return view('home');
})->name('home')->middleware('Polisman');
Route::get('lang/ar', function () {
    session()->put('local', 'ar');
    return redirect()->back();
})->name('ar');

Route::get('lang/en', function () {
    session()->put('local', 'en');
    return redirect()->back();
})->name('en');
Route::get ('flights',[flightsController::class ,'index'])->name('flights');
Route::get ('create',[flightsController::class ,'create'])->name('create');
Route::post ('add_flight',[flightsController::class ,'add_flight'])->name('add_flight');
Route::get ('update_flight/{id}',[flightsController::class ,'update_flight'])->name('update_flight');
Route::post ('save_u_flight/{id}',[flightsController::class ,'save_u_flight'])->name('save_u_flight');
Route::get ('delete_flight/{id}',[flightsController::class ,'delete_flight'])->name('delete_flight');
Route::get ('soft_delete/{id}',[flightsController::class ,'soft_delete'])->name('soft_delete');
Route::get ('restore_flight/{id}',[flightsController::class ,'restore_flight'])->name('restore_flight');
Route::get ('deleted_flights',[flightsController::class ,'deleted_flights'])->name('deleted_flights');
Route::resource('countres',countresController::class);
Route::resource('course',courseController::class);
Route::resource('users',userController::class);
Route::resource('traning_courses',traning_courses::class);
Route::get ('details/{id}',[traning_courses_enrolments::class,'details'])->name('details');
Route::get ('AddStudentsToTraningCourses/{id}',[traning_courses_enrolments::class,'AddStudentsToTraningCourses'])->name('AddStudentsToTraningCourses');
Route::post ('DoAddStudentsToTraningCourses/{id}',[traning_courses_enrolments::class,'DoAddStudentsToTraningCourses'])->name('DoAddStudentsToTraningCourses');
Route::post ('search',[userSearchController::class,'search'])->name('search');


 
Route::get('psr7', function (ServerRequestInterface $request) {
        $method = $request->getMethod();
        $url = $request->getUri();
        $header =$request->getHeaders();

        return response()->json([       
         'method'=>$method,
        'url'=>(string) $url,
        'headers'=>$header
        ])  ;

      
});



Route::get ('weel',[welcomController::class ,'index']);
Route::get ('myfasad',[welcomController::class ,'myfasad']);

Route::fallback(function () {
    return 'الصفحة غير موجودة';

















});