<?php

use App\Models\UserModel;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::get('/UserModel',function() {
    //variable namatable  first atau all
    $data = UserModel::all();
    return view('user',compact('data'));
});
