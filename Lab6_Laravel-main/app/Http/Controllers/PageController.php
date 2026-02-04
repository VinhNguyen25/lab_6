<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return "Đây là trang Home từ Controller";
    }

    public function about()
    {
        return "Trang About - Sinh viên Laravel";
    }
}
