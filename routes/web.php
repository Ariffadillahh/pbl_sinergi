<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user', function () {
    try {
        $songs = DB::table('USERS')->get(); // ambil 5 data
        return response()->json($songs);
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
