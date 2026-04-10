<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.dashboard');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
});

Route::get('/admin/menu', function () {
    return view('admin.menu');
});

Route::get('/admin/inventory', function () {
    return view('admin.inventory');
});

Route::get('/admin/personnel', function () {
    return view('admin.personnel');
});

Route::get('/admin/schedule', function () {
    return view('admin.schedule');
});

Route::get('/admin/tables', function () {
    return view('admin.tables');
});
