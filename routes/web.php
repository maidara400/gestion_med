<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboardadmin',function(){
    return view('dashboard.admin');
});
Route::get('/dashboardpatient',function(){
    return view('dashboard.patient');
});
Route::get('/dashboardmedecin',function(){
    return view('dashboard.medecin');
});

