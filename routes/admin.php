<?php
use Illuminate\Support\Facades\Route;

Route ::prefix('admin')->group(function(){
Route::get('/hiii', function () {
    return "HI MI nIGa";
});



});

