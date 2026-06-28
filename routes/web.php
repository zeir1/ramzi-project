<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DeviceController;

// Route::get('/', function () {
//     return view('home');
// });



Route::get('/', function () {
    return view('main');
});

Route::get('/devices', function () {
    return view('home');
});
Route::get('/search', function () {
    return view('search');
});

Route::get('/services',function(){

return view('services');

});

Route::get('/location',function(){

return view('location');

});


// API البحث
Route::post('/device/search', [DeviceController::class, 'search']);


Route::middleware('auth')->group(function () {

    Route::get('/admin/devices', [DeviceController::class, 'index']);

    Route::post('/admin/devices', [DeviceController::class, 'store']);

});



// صفحة التعديل
Route::get('/admin/devices/{id}/edit',
    [DeviceController::class, 'edit']);

// حفظ التعديل
Route::put('/admin/devices/{id}',
    [DeviceController::class, 'update']);

// حذف الجهاز
Route::delete('/admin/devices/{id}',
    [DeviceController::class, 'destroy']);



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';