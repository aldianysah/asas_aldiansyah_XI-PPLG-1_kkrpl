<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dasbord');

});
Route::get('/dataguru', function () {
    return view('dataguru');

});
Route::get('/about', function () {
    return view('about');

});
