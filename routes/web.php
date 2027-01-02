<?php

use Illuminate\Support\Facades\Route;


Route::get('/test', function () {
    return view('welcome');
});

Route::get('/acomta', function () {
    return view('acomta');
});