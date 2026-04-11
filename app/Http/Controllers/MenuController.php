<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all(); // lấy dữ liệu từ DB

     return view('admin.menu', compact('menus'));
    }
}