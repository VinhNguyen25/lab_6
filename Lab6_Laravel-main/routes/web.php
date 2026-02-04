<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return "Chào mừng đến với Laravel";
});
Route::get('/about', function () {
    return "Họ tên: Nguyễn Thành Vinh - Lớp:D18CNPM2 - MSSV: 238103107";
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/tong/{a}/{b}', function ($a, $b) {
    $tong = $a + $b;
    return "Tổng của $a và $b là: $tong";
});
Route::get('/sinh-vien/{name}/{age?}', function ($name, $age = 20) {
    return "Sinh viên: $name - Tuổi: $age";
});
Route::prefix('admin')->group(function () {

    Route::get('/users', function () {
        return "Danh sách người dùng";
    });

    Route::get('/products', function () {
        return "Danh sách sản phẩm";
    });

});
Route::get('/product/{id}', function ($id) {
    return "Sản phẩm có ID: $id";
})->where('id', '[0-9]+');
Route::get('/date/{date}', function ($date) {
    return "Bạn đã nhập ngày: $date";
})->where('date', '[0-9]{4}-[0-9]{2}-[0-9]{2}');
Route::get('/home2', [PageController::class, 'home']);
Route::get('/about2', [PageController::class, 'about']);

