<?php

use App\Http\Controllers\PickupController;
use App\Models\Pickup;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Aplikasi Penjemputan Murid', 'pickups' => Pickup::join('students', 'student_id', '=', 'students.npm')->whereDate('created_at', today())->where('picked_up', false)->orderBy('created_at', 'asc')->get()]);
});

Route::get('/data', function () {
    return view('data', ['title' => 'Data Master Murid']);
});

Route::get('/queue', function () {
    return view('queue', [
        'title' => 'Antrian Penjemputan Anak', 
        'pickups' => Pickup::join('students', 'student_id', '=', 'students.npm')->whereDate('created_at', today())->where('picked_up', false)->orderBy('created_at', 'asc')->get(),
        'time' => now()
    ]);
});

Route::get('/report', function () {
    return view('report', ['title' => 'Laporan Penjemputan Murid']);
});

Route::get('/help', function () {
    return view('help', ['title' => 'Cara Pemakaian Aplikasi']);
});

Route::post('/pickup/add', [PickupController::class, 'addPickup']);

Route::put('/pickup/{id}', [PickupController::class, 'update']);
