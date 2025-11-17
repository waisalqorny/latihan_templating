<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portfolio'); // Nama ini harus sama dengan nama file di resources/views
});