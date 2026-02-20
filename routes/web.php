<?php

use Illuminate\Support\Facades\Route;

Route::get('/menu', function () {
    return view('menu');
});

Route::get('/header', function () {
    return view('header');
});

Route::get('/footer', function () {
    return view('footer');
});

Route::get('/body', function () {
    return view('body');
});
