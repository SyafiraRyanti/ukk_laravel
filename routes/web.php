<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/galeri', function () {
    return view('galeri');
});
Route::get('/berita', function () {
    return view('berita');
});
Route::get('/ekstrakurikuler', function () {
    return view('ekstrakurikuler');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/berita1', function () {
    return view('berita1');
});