<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('logs', function(){

    if( request('clear') ) {
        \DB::table('api_logs')->truncate();
        return Redirect::to('logs');
    }

    return view('logs');
});