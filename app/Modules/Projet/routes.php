<?php

use Illuminate\Support\Facades\Route;

Route::prefix('projet')->name('projet.')->group(function () {

    Route::get('/', function () {
        return view('projet::dashboard');
    })->name('dashboard');

});
