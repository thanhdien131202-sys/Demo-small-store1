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
    public function filter($category_id = null)
        {
            if ($category_id) {
                $menus = Menu::where('category_id', $category_id)->get();
            } else {
                $menus = Menu::all();
            }

            return view('admin.menu', compact('menus'));
        }
}