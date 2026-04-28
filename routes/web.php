<?php
use App\Models\Menu;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/test-db', function () {
    return Menu::all();
});

Route::get('/', function () {
    return view('admin.dashboard');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
});

Route::get('/admin/menu', [MenuController::class, 'index']);

Route::get('/admin/inventory', function () {
    return view('admin.inventory');
});

Route::get('/admin/personnel', function () {
    return view('admin.personnel');
});

Route::get('/admin/schedule', function () {
    return view('admin.schedule');
});

Route::get('/admin/business', function () {
    return view('admin.business');
});

Route::get('/admin/promotion', function () {
    return view('admin.promotion');
});

Route::get('/admin/tables', function () {
    return view('admin.tables');
});

Route::get('/admin/customers', function () {
    return view('admin.customers');
});

//lọc menu theo category
Route::get('/menu/{category_id}', [MenuController::class, 'filter'])->name('menu.filter');